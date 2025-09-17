<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscUser', array("id" => "add_user"));
                ?>
                <div class="row">
                    <div class="col-md-12">
                        <?php
                        $user_type_options = array();
                        if (isset($user_type_details)) {
                            foreach ($user_type_details as $user_type_detail) {
                                if (!$edit_page) {
                                    if ($user_type_detail['OoscUserType']['out_id'] != Configure::read('ADMIN_USER_TYPE')) {
                                        $user_type_options [$user_type_detail['OoscUserType']['out_id']] = $user_type_detail['OoscUserType']['out_user_type'];
                                    }
                                } else {
                                    if ($user_type_detail['OoscUserType']['out_id'] != Configure::read('ADMIN_USER_TYPE')) {
                                        $user_type_options [$user_type_detail['OoscUserType']['out_id']] = $user_type_detail['OoscUserType']['out_user_type'];
                                    }
                                }
                            }
                        }
                        // User Type//
                        echo $this->Form->input('user_type', 
                                array(
                                    'options' => $user_type_options, 
                                    'id' => 'user_type',
                                    'class' => 'form-control select', 
                                    'label' => 'User Type <span class="text-danger"> *</span>', 
                                    'data-rule-mandatory' => 'true',
                                    'div' => array('class' => 'form-group'), 
                                    'value' => isset($user_details['OoscUser']['ou_user_type_id']) ? $user_details['OoscUser']['ou_user_type_id'] : '',
                                    'empty' => 'Select User Type',
                                    'onchange' => 'set_email_contact_validation(this.value)'
                                )
                            );
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        //First Name //
                        echo $this->Form->input("first_name", array('class' => 'form-control', 'id' => 'first_name', 'label' => 'First Name<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin2Max255' => 'true', 'value' => isset($user_details['OoscUser']['ou_user_first_name']) ? $user_details['OoscUser']['ou_user_first_name'] : ''));
                        ?>

                    </div>                                            
                    <div class="col-md-6">
                    <?php
                    //Last Name //
                    echo $this->Form->input("last_name", array('class' => 'form-control', 'id' => 'last_name', 'label' => 'Last Name', 'div' => array('class' => 'form-group'), 'data-rule-notRequiredMin2Max255' => 'true', 'value' => isset($user_details['OoscUser']['ou_user_last_name']) ? $user_details['OoscUser']['ou_user_last_name'] : ''));
                    ?>
                    </div>
                </div>
                <!-- .row Ends Here -->

                <!--- row Begins Here -->
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        //Username //
                        if (isset($edit_page) && $edit_page) {
                            echo $this->Form->input('username', array('type' => 'hidden', 'value' => $user_details['OoscUser']['ou_user_name']));
                            echo $this->Form->input("username", array('class' => 'form-control', 'id' => 'username', 'label' => 'Username<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin2Max20' => 'true', 'value' => isset($user_details['OoscUser']['ou_user_name']) ? $user_details['OoscUser']['ou_user_name'] : '', 'disabled'));
                        } else {
                            //Added code to make username disable if surveyor user type selected.
                            $username_disabled = '';
                            
                            //Commented by Arihant Jain as multiple teachers can be created for one school so username will have to be entered.
                            //if(isset($user_details['OoscUser']['ou_user_type_id']) && $user_details['OoscUser']['ou_user_type_id'] == '8') {
                            //    $username_disabled = 'disabled';
                            //}
                            echo $this->Form->input("username", array('class' => 'form-control', 'id' => 'username', 'label' => 'Username<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-requiredMin2Max20' => 'true', 'value' => isset($user_details['OoscUser']['ou_user_name']) ? $user_details['OoscUser']['ou_user_name'] : '', $username_disabled));
                        }

                        if (isset($user_name_error) && !empty($user_name_error)) {
                            ?>
                            <label id="username-error" class="validation-error-label" for="username"><?php echo $user_name_error; ?></label>
                            <?php
                        }
                        ?>
                    </div> 
                    <div class="col-md-6">
                        <?php
                        //Unique Code //
                        echo $this->Form->input("unique_code", array('class' => 'form-control', 'id' => 'unique_code', 'label' => 'Employee Id', 'div' => array('class' => 'form-group'), 'data-rule-notRequiredMin1Max255' => 'true', 'value' => isset($user_details['OoscUser']['ou_user_unique_code']) ? $user_details['OoscUser']['ou_user_unique_code'] : ''));
                        if (isset($user_code_error) && !empty($user_code_error)) {
                            ?>
                            <label id="code-error" class="validation-error-label" for="unique_code"><?php echo $user_code_error; ?></label>
                            <?php
                        }
                        ?>

                    </div> 
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        //Email //
                        echo $this->Form->input("email", array('class' => 'form-control', 'type' => 'text', 'id' => 'email', 'label' => 'Email<span  style="font-size:10px;font-style: italic;">  (mandatory for state, district and zone level user)</span>', 'div' => array('class' => 'form-group'), 'data-rule-notRequiredEmail' => 'true', 'value' => isset($user_details['OoscUser']['ou_email_id']) ? $user_details['OoscUser']['ou_email_id'] : ''));
                        if (isset($user_email_error) && !empty($user_email_error)) {
                            ?>
                            <label id="email-error" class="validation-error-label" for="email"><?php echo $user_email_error; ?></label>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="col-md-6">
                        <?php
                        //Contact Number  //
                        echo $this->Form->input("contact_no", array('class' => 'form-control', 'type' => 'text', 'id' => 'contact_no', 'label' => 'Contact No.<span  style="font-size:10px;font-style: italic;">  (mandatory for state, district and zone level user)</span>', 'div' => array('class' => 'form-group'), 'data-rule-notRequiredMobile' => 'true', 'value' => isset($user_details['OoscUser']['ou_user_contact_no']) && !empty($user_details['OoscUser']['ou_user_contact_no']) ? $user_details['OoscUser']['ou_user_contact_no'] : ''));
                        ?>
                    </div>
                </div>
                <!-- .row Ends Here -->

                <!--- row Begins Here -->
                <?php
                //Password and confirm Password functionality has been removed while edit as J&K asked to autogenerate the password for Teacher and School User. For other, reset link will be sent over email.
                //Code commented by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
                ?>
                <div class="row">
                        <?php
                        if ($edit_page !== null) {
                            ?>
<!--                        <div class="col-md-6">
                        <?php
                        //Password //
                        echo $this->Form->input("password", array('type' => 'password', 'class' => 'form-control', 'id' => 'password', 'label' => 'Password', 'div' => array('class' => 'form-group'), 'data-rule-notRequiredPasswd' => 'true'));
                        ?>
                        </div>                                            
                        <div class="col-md-6">
                        <?php
                        //Confirm Password //
                        echo $this->Form->input("confirm_password", array('type' => 'password', 'class' => 'form-control', 'id' => 'confirm_password', 'label' => 'Confirm Password', 'div' => array('class' => 'form-group'), 'data-rule-confirmPasswd' => 'true'));
                        ?>
                        </div>-->
                        <?php } else {
                            ?>
                        <div class="col-md-6">
                            <?php
                            //Password //
                            echo $this->Form->input("password", array('type' => 'password', 'class' => 'form-control', 'id' => 'password', 'label' => 'Password<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-passwd' => 'true'));
                            ?>
                        </div>                                            
                        <div class="col-md-6">
                        <?php
                        //Confirm Password //
                        echo $this->Form->input("confirm_password", array('type' => 'password', 'class' => 'form-control', 'id' => 'confirm_password', 'label' => 'Confirm Password<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-confirmPasswd' => 'true'));
                        ?>
                        </div>
                        <?php }
                        ?>
                </div>
                <?php
                echo $this->Form->submit(
                        'Submit', array('div' => array('class' => 'form-group text-center mt-lg'), 'class' => 'btn btn-primary')
                );
                echo $this->Form->end();
                ?>
            </div>
        </div>
    </div>
</div>
<script>
    <?php //BOC: Made changes to enable/disable the username for the surveyor user type. By Akash Roshan On 17-November-2020 PM ID: 119820?>	
        //Commented by Arihant Jain as multiple teachers can be created for one school so username will have to be entered.
//    $(document).on('change', '#user_type', function () {
//        var user_type = $("#user_type").val();
//        if(user_type == '8') {
//            $("#username").prop("disabled", true);
//        } else {
//            $("#username").prop("disabled", false);
//        }
//    });
    <?php //EOC: Made changes to enable/disable the username for the surveyor user type. By Akash Roshan On 17-November-2020 PM ID: 119820?>	
</script>
