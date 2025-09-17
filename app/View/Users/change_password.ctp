<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <form id="change_password" method="post" action="" class="validateJs" enctype="multipart/form-data" novalidate="novalidate">
                            <input type="hidden" name="_method" value="POST">
                            <?php echo $this->MyForm->csrfField();?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row form-group">
                                        <div class="col-md-12">
                                            <label for="password">Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" value="<?php echo $form_details['password']; ?>" data-rule-passwd="true">
                                            <?php if (isset($password_error) && !empty($password_error)) { ?>
                                            <label id="password-error" class="error" for="password"><?php echo $password_error; ?></label>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row form-group">
                                        <div class="col-md-12">
                                            <label for="confirm_password">Confirm Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" value="<?php echo $form_details['confirm_password']; ?>" data-rule-passwd="true" data-rule-confirmPasswd="true">
                                            <?php if (isset($confirm_password_error) && !empty($confirm_password_error)) { ?>
                                            <label id="confirm_password-error" class="error" for="confirm_password"><?php echo $confirm_password_error; ?></label>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row text-center mt-10">
                                <div class="col-md-12 form-group">
                                    <input type="submit" name="submit" class="btn btn-primary" value="Submit" />
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
