 
    <div class="row">
        <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
            <div class="panel panel-flat">
                <div class="panel-body">
                    <?php
                    echo $this->Form->create('OoscLanguage', array("id" => "add_language"));
                    ?>
                    <div class="col-md-12">
                    <?php    
                    echo $this->Form->input("language_name", array('class' => 'form-control', 'label' => 'Language Name<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin2Max255' => 'true','value'=>$language_details['OoscLanguage']['ol_language_name']));
                    ?>
                    <?php if (isset($language_name_error) && !empty($language_name_error)) { ?>
                        <label id="language_name-error" class="validation-error-label" for="language_name"><?php echo $language_name_error; ?></label>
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
