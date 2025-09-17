<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                    <?php
                    echo $this->Form->create('OoscCdblock', array('id' => 'add_cdblock'));
                    ?>
                    <div class="form-group col-md-12">
                    <?php
                    // CDBlock ID
                    if (isset($edit) && $edit) {
                        echo $this->Form->input("cdblock_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($cdblock_details['OoscCdblock']['ocb_id']) && !empty($cdblock_details['OoscCdblock']['ocb_id']) ? $cdblock_details['OoscCdblock']['ocb_id'] : '' ));
                        echo $this->Form->input("cdblock_number", array('class' => 'form-control', 'id' => 'cdblock_number', 'label' => 'CDBlock ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max6' => 'true', 'data-rule-digit' => 'true','value'=> isset($cdblock_details['OoscCdblock']['ocb_id']) && !empty($cdblock_details['OoscCdblock']['ocb_id']) ? $cdblock_details['OoscCdblock']['ocb_id'] : '', 'disabled' => true ));
                    } else {
                        echo $this->Form->input("cdblock_number", array('class' => 'form-control', 'id' => 'cdblock_number', 'label' => 'CDBlock ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max6' => 'true', 'data-rule-digit' => 'true','value'=> isset($cdblock_details['OoscCdblock']['ocb_id']) && !empty($cdblock_details['OoscCdblock']['ocb_id']) ? $cdblock_details['OoscCdblock']['ocb_id'] : '' ));
                    }
                        ?>
                    </div> 
                    
                    <?php   
                    //CDBlock Name
                    if (isset($languages) && !empty($languages)) {
                        foreach ($languages as $language) {
                            echo '<div class="form-group col-md-12">';
                            echo $this->Form->input("cdblock_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'label' => 'CDBlock Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true', 'value' => isset($cdblock_details['OoscCdblock']['ocb_cdblock_name_'.$language['OoscLanguage']['ol_id']]) && !empty($cdblock_details['OoscCdblock']['ocb_cdblock_name_'.$language['OoscLanguage']['ol_id']]) ? $cdblock_details['OoscCdblock']['ocb_cdblock_name_'.$language['OoscLanguage']['ol_id']] : ''));
                            echo '</div>';
                        }
                    }
                    ?>
                        <?php if (isset($cdblock_name_error) && !empty($cdblock_name_error)) { ?>
                        <div class="form-group col-md-12">
                            <label id="cdblock_name-error" class="validation-error-label" for="cdblock_name"><?php echo $cdblock_name_error; ?></label>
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
