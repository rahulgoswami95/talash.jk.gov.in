     
    <div class="row">
        <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
            <div class="panel panel-flat">
                <div class="panel-body">
                    <?php
                    echo $this->Form->create('APIVersionUpgrade', array("id" => "api_version_upgrade"));
                    ?>
                    <div class="col-md-12">
                    <?php 
                    // API Version
                    echo $this->Form->input("api_version", array('class' => 'form-control', 'id' => 'api_version', 'label' => 'API Version<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-price' => 'true', 'value'=> isset($api_version_upgrade_details) && !empty($api_version_upgrade_details) ? $api_version_upgrade_details : '' ));
                    ?>
                    <?php if (isset($api_version_error) && !empty($api_version_error)) { ?>
                        <label id="api_version-error" class="validation-error-label" for="api_version"><?php echo $api_version_error; ?></label>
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