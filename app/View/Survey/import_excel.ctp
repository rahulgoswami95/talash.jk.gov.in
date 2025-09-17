<div class="row">
    <div class="col-sm-8 col-lg-offset-2">
        <div class="panel panel-flat">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <form id="import_excel" method="post" action="" enctype="multipart/form-data">
                            <div class="col-md-12 col-sm-8">
                                <?php if (isset($error) && $error) { ?>
                                <div class="alert alert-danger alert-bordered">
                                    <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>
                                    <?php
                                    //Wron Headers Error
                                    if (isset($wrongHeaderErrorMsg) && !empty($wrongHeaderErrorMsg)) {
                                        echo $wrongHeaderErrorMsg;
                                    }
                                    //Districts List which do not exists
                                    if (isset($districtErrorMsg) && !empty($districtErrorMsg) && isset($districtNotExist) && count($districtNotExist) > 0) {
                                        echo $districtErrorMsg . '- ' . implode("<br>- ", $districtNotExist) . '<br><br>';
                                    }
                                    //Blocks List which do not exists
                                    if (isset($blockErrorMsg) && !empty($blockErrorMsg) && isset($blockNotExist) && count($blockNotExist) > 0) {
                                        echo $blockErrorMsg . '- ' . implode("<br>- ", $blockNotExist) . '<br><br>';
                                    }
                                    //Empty Cell Value Messages
                                    if (isset($emptyCellErrorMsg) && !empty($emptyCellErrorMsg)) {
                                        echo implode("<br>", $emptyCellErrorMsg);
                                    }
                                    ?>
                                </div>
                                <?php } else if (isset($success) && $success) { ?>
                                <div class="alert alert-success alert-bordered">
                                    <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>
                                    <?php
                                    echo 'Success! Data uploaded successfully. You can find summary below -<br>';
                                    echo '- Total Panchayats/Municipals Inserted: ' . $totalPanchayat . '<br>';
                                    echo '- Total Villages/Wards Inserted: ' . $totalVillage . '<br>';
                                    echo '- Total Habitations Inserted: ' . $totalHabitation . '<br>';
                                    echo '- Total Children Coaching Centers Inserted: ' . $totalCoaching . '<br>';
                                    echo '- Total Women Saksharta Kendras Inserted: ' . $totalKendra . '<br>';
                                    echo '- Total Users Inserted: ' . $totalUser . '<br>';
                                    ?>
                                </div>
                                <?php } ?>
                                <div class="form-group">
                                    <label for="file">Upload Excel <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="file" name="file" data-rule-requiredExcel="true" />
                                    <!--<span class="help-block mt-none"><i class="fa fa-info-circle mr-xs"></i>Document size should not exceed 10 MB. Only .xls and .xlsx documents are allowed to upload.</span>-->
                                    <?php if (isset($file_upload_error) && !empty($file_upload_error)) { ?>
                                    <label id="excel_file-error" class="error" for="file"><?php echo $file_upload_error; ?></label>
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