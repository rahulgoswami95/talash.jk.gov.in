<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                    echo $this->Form->create('users', array("id" => "edit_user"));
                ?>
                    <div class="row">
                        <div class="col-md-6">
                            <?php
                                // User Type//
                                $user_type_options = array('Director','Super Admin','Administrator','Logistics Manager','Case Handler');
                                echo $this->Form->input(
                                        'user_type',                                    
                                        array('options' => $user_type_options,'class'=>'form-control','id'=>'select2-select-user_type','label' => 'User Type<span class="text-danger"> *</span>','div' => array('class' => 'form-group'),'data-rule-mandatory' => 'true','default'=>'0',
                                                 'empty' => 'Select User Type'
                                                )
                                  );
                            ?>
                        </div>
                        <div class="col-md-6">
                             <?php
                                //  Company//
                                $company_options = array('Protocol Insurance Surveyors and Loss Assessors','Protocol Insurance Surveyors','Protocol Surveyors and Assessors');
                                echo $this->Form->input(
                                        'user_type',                                    
                                        array('options' => $company_options,'class'=>'form-control','id'=>'select2-select-pisla_company','label' => '  Company<span class="text-danger"> *</span>','div' => array('class' => 'form-group'),'data-rule-mandatory' => 'true','default'=>'0',
                                                 'empty' => 'Select   Company'
                                                )
                                  );
                            ?>
                        </div>                                         
                    </div>
                    <!-- .row Ends Here -->

                    <!-- row Begins Here -->
                    <div class="row">
                        <div class="col-md-6">
                            <?php
                                //First Name //
                                echo $this->Form->input("first_name",array('class'=>'form-control','id'=>'first_name','label' => 'First Name<span class="text-danger"> *</span>','div' => array('class' => 'form-group'),'data-rule-requiredMin2Max255'=>'true','default'=>'Vikram'));
                            ?>
                        </div>                                            
                        <div class="col-md-6">
                            <?php
                                //Last Name //
                                echo $this->Form->input("last_name",array('class'=>'form-control','id'=>'last_name','label' => 'Last Name','div' => array('class' => 'form-group'),'data-rule-notRequiredMin2Max255'=>'true','default'=>'Johar'));
                            ?>
                        </div>
                    </div>
                    <!-- .row Ends Here -->

                    <!--- row Begins Here -->
                    <div class="row">
                        <div class="col-md-6">
                            <?php
                                //Username //
                                echo $this->Form->input("username",array('class'=>'form-control','id'=>'username','label' => 'Username<span class="text-danger"> *</span>','div' => array('class' => 'form-group'),'data-rule-requiredMin2Max20'=>'true','default'=>'vjohar'));
                            ?>
                        </div>                                            
                        <div class="col-md-6">
                            <?php
                                //Email //
                                echo $this->Form->input("email",array('class'=>'form-control','id'=>'email','label' => 'Email<span class="text-danger"> *</span>','div' => array('class' => 'form-group'),'data-rule-email'=>'true','default'=>'vj@gmail.com'));
                            ?>
                        </div>
                    </div>
                    <!-- .row Ends Here -->

                    <!--- row Begins Here -->
                    <div class="row">
                        <div class="col-md-6">
                            <?php
                                //Password //
                                echo $this->Form->input("password",array('type'=>'password','class'=>'form-control','id'=>'password','label' => 'Password','div' => array('class' => 'form-group'),'data-rule-notRequiredPasswd'=>'true'));
                            ?>
                        </div>                                            
                        <div class="col-md-6">
                            <?php
                                //Confirm Password //
                                echo $this->Form->input("confirm_password",array('type'=>'password','class'=>'form-control','id'=>'confirm_password','label' => 'Confirm Password','div' => array('class' => 'form-group'),'data-rule-notRequiredPasswd'=>'true'));
                            ?>
                        </div>
                    </div>
                    <!-- .row Ends Here -->
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                                //Contact No. //
                                echo $this->Form->input("contact_number",array('class'=>'form-control','id'=>'contact_number','label' => 'Contact No.<span class="text-danger"> *</span>','div' => array('class' => 'form-group'),'data-rule-mobile'=>'true','default'=>'7838759756'));
                            ?>
                        </div> 
                    </div>                                      
                    <!-- row ends Here -->
                    <?php
                        echo $this->Form->submit(
                                        'Submit', 
                                        array('div' => array('class'=>'form-group text-center mt-lg'),'class' => 'btn btn-primary')
                                );
                        echo $this->Form->end();
                    ?>
            </div>
        </div>
    </div>
</div>
