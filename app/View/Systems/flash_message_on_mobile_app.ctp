     
    <div class="row">
        <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
            <div class="panel panel-flat">
                <div class="panel-body">
                    <?php
                    echo $this->Form->create('FlashMessageOnMobileApp', array("id" => "message_to_flash_on_app"));
                    ?>
                    <div class="col-md-12">
                    <?php
                    //app falsh message
                    echo $this->Form->input("app_flash_message", array('class' => 'form-control', 'id' => 'app_flash_message', 'label' => 'App Flash Message<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin2Max255' => 'true', 'value'=> isset($flash_message_details) && !empty($flash_message_details) ? $flash_message_details : '' ));
                    
                    //app falsh message start date
                    echo $this->Form->input("app_flash_message_start_date", array('class' => 'form-control pickadate-accessibility', 'id' => 'app_flash_message_start_date', 'label' => 'App Flash Message Start Date<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group pickadate-accessibility'), 'data-rule-mandatory' => 'true', 'value'=> isset($flash_message_start_date_details) && !empty($flash_message_start_date_details) ? $flash_message_start_date_details : '' ));
                    
                    //app falsh message end date
                    echo $this->Form->input("app_flash_message_end_date", array('class' => 'form-control pickadate-accessibility', 'id' => 'app_flash_message_end_date', 'label' => 'App Flash Message End Date<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group pickadate-accessibility'), 'data-rule-mandatory' => 'true', 'value'=> isset($flash_message_end_date_details) && !empty($flash_message_end_date_details) ? $flash_message_end_date_details : '' ));
                    
                    if (isset($flat_message_error) && !empty($flat_message_error)) { ?>
                        <label id="flat_message-error" class="validation-error-label" for="flat_message"><?php echo $flat_message_error; ?></label>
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