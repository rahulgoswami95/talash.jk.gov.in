 
    <div class="row">
        <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
            <div class="panel panel-flat">
                <div class="panel-body">
                    <?php
                    echo $this->Form->create('OoscDistrict', array("id" => "add_district"));
                    ?>
                    <div class="col-md-12">
                    <?php 
                    // District ID
                    if (isset($edit) && $edit) {
                        echo $this->Form->input("district_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($district_details['OoscDistrict']['od_id']) && !empty($district_details['OoscDistrict']['od_id']) ? $district_details['OoscDistrict']['od_id'] : '' ));
                        echo $this->Form->input("district_number", array('class' => 'form-control', 'id' => 'district_number', 'label' => 'District ID<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin1Max4' => 'true', 'data-rule-digit' => 'true','value'=> isset($district_details['OoscDistrict']['od_id']) && !empty($district_details['OoscDistrict']['od_id']) ? $district_details['OoscDistrict']['od_id'] : '', 'disabled' => true ));
                    } else {
                        echo $this->Form->input("district_number", array('class' => 'form-control', 'id' => 'district_number', 'label' => 'District ID<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'),  'data-rule-requiredMin1Max4' => 'true', 'data-rule-digit' => 'true','value'=> isset($district_details['OoscDistrict']['od_id']) && !empty($district_details['OoscDistrict']['od_id']) ? $district_details['OoscDistrict']['od_id'] : '' ));
                    }
                    //echo $this->Form->input("district_number", array('class' => 'form-control', 'label' => 'District ID<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin1Max4' => 'true', 'data-rule-digit' => 'true' ,'value'=>$district_details['OoscDistrict']['od_id']));
                    ?>
                    </div> 
                    <div class="col-md-12">
                    <?php   
                    if (isset($languages) && !empty($languages)) {
                        foreach ($languages as $language) {
                            echo $this->Form->input("district_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'label' => 'District Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin2Max255' => 'true','value'=> isset($district_details['OoscDistrict']['od_district_name_'.$language['OoscLanguage']['ol_id']]) && !empty($district_details['OoscDistrict']['od_district_name_'.$language['OoscLanguage']['ol_id']]) ? $district_details['OoscDistrict']['od_district_name_'.$language['OoscLanguage']['ol_id']] : ''));
                        }
                    }
                    ?>
                    <?php if (isset($district_name_error) && !empty($district_name_error)) { ?>
                        <label id="district_name-error" class="validation-error-label" for="district_name"><?php echo $district_name_error; ?></label>
                    <?php } ?>
                    </div>  
                    <div class="col-md-12">    
                    <?php
                    // Submit Button
                    echo $this->Form->submit(
                            'Submit', array('name'=>'submit','div' => array('class' => 'form-group text-center mt-lg'), 'class' => 'btn btn-primary','value'=>'Submit')
                    );
                    echo $this->Form->end();
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
