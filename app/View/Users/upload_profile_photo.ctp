<div style="font-size:30 px;color:red;">Page not available</div><?php die; ?>

<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <form id="upload_profile_pic" method="post" action="" enctype="multipart/form-data">
                            <?php echo $this->MyForm->csrfField();?>
                            <div class="col-md-12 col-sm-8">
                                <div class="form-group">
                                    <label for="upload_profile_pic">Upload Profile Photo <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="file" name="file" data-rule-requiredimage="true" />
                                    <span class="help-block mt-none"><i class="fa fa-info-circle mr-xs"></i>Image size should not exceed 2 MB. Only .jpg, .png and .gif images are allowed to upload.</span>
                                    <?php if (isset($file_upload_error) && !empty($file_upload_error)) { ?>
                                    <label id="upload_profile_pic-error" class="error" for="file"><?php echo $file_upload_error; ?></label>
                                    <?php } ?>
                                </div>
                                <div class="form-group">
                                    <input type="submit" name="submit" class="btn btn-primary" value="Upload" />
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
