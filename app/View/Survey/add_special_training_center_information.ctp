<style>
    /*css for the date-picker*/
    .pickadate-accessibility {
        cursor: pointer !important;
    }
</style>
<form name="form_special_training" id="form_special_training" class="validateJs" method="post" enctype="multipart/form-data">
    <?php echo $this->MyForm->csrfField();?>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">
                    <!--OOSC Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold">Special Training Center Details <small class="display-block">Special Training Center details are given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">UDISE Code of Training Center</label>
                                <span class="text-semibold"><?php if(isset($final_special_monitoring_detail_array['school_code'])) echo $final_special_monitoring_detail_array['school_code'];?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Name of Training Center</label>
                                <span class="text-semibold"><?php if(isset($final_special_monitoring_detail_array['school_name'])) echo $final_special_monitoring_detail_array['school_name'];?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">

                    <!--Strategy for Mainstreaming Details-->
                    <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Monitoring of Residential/Non-Residential Special Training Center <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="start_date_center">Starting Date of Center<span class="text-danger"> *</span></label>
                                <input type="text" readonly class="form-control pickadate-accessibility" id="start_date_center" name="start_date_center" data-rule-mandatory="true" value="<?php if(isset($final_special_monitoring_detail_array['center_start_date']) && !empty($final_special_monitoring_detail_array['center_start_date'])) {echo date("d-M-Y", strtotime($final_special_monitoring_detail_array['center_start_date']));}?>"/>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="center_support">Support of Teacher/Resource Person<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="center_support" name="center_support" data-rule-mandatory="true">
                                    <option value="">Select Option</option>
                                    <?php
                                    if (isset($si_center_support) && !empty($si_center_support)) {
                                        foreach ($si_center_support as $center_support) {
                                            if (isset($final_special_monitoring_detail_array['teacher_support']) && $final_special_monitoring_detail_array['teacher_support'] == $center_support['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="' . $center_support['OoscDropdownContent']['odrc_id'] . '">' . $center_support['OoscDropdownValue']['odv_value'] . '</option>';
                                            } else {
                                                echo '<option value="' . $center_support['OoscDropdownContent']['odrc_id'] . '">' . $center_support['OoscDropdownValue']['odv_value'] . '</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="teacher_training_status">Training School Teacher/Resource Person<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="teacher_training_status" value="1" <?php 
                                        if (isset($final_special_monitoring_detail_array['training_status']) && !empty($final_special_monitoring_detail_array['training_status'])) {
                                            if($final_special_monitoring_detail_array['training_status'] == '1') {
                                                echo 'checked';
                                            }
                                        } else {
                                            echo 'checked';
                                        }
                                       ?>>
                                    No
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="teacher_training_status" value="2" <?php if (isset($final_special_monitoring_detail_array['training_status']) && $final_special_monitoring_detail_array['training_status'] == '2') { echo 'checked'; } ?>>
                                    Yes
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="training_duration">Duration of Training<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="training_duration" name="training_duration" data-rule-mandatory="true">
                                    <option value="">Select Option</option>
                                    <?php
                                    if (isset($si_training_duration) && !empty($si_training_duration)) {
                                        foreach ($si_training_duration as $training_duration) {
                                            if (isset($final_special_monitoring_detail_array['training_duration']) && $final_special_monitoring_detail_array['training_duration'] == $training_duration['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="' . $training_duration['OoscDropdownContent']['odrc_id'] . '">' . $training_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                            } else {
                                                echo '<option value="' . $training_duration['OoscDropdownContent']['odrc_id'] . '">' . $training_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="additional_support">Is additional support required ?<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="additional_support" value="1" <?php 
                                        if (isset($final_special_monitoring_detail_array['additional_support_required']) && !empty($final_special_monitoring_detail_array['additional_support_required'])) {
                                            if($final_special_monitoring_detail_array['additional_support_required'] == '1') {
                                                echo 'checked';
                                            }
                                        } else {
                                            echo 'checked';
                                        }
                                       ?>>
                                    No
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="additional_support" value="2" <?php if (isset($final_special_monitoring_detail_array['additional_support_required']) && $final_special_monitoring_detail_array['additional_support_required'] == '2') { echo 'checked'; } ?>>
                                    Yes
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="teaching_modules_availability">Is teaching modules available ?<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="teaching_modules_availability"  value="1" <?php 
                                        if (isset($final_special_monitoring_detail_array['teaching_modules_availability']) && !empty($final_special_monitoring_detail_array['teaching_modules_availability'])) {
                                            if($final_special_monitoring_detail_array['teaching_modules_availability'] == '1') {
                                                echo 'checked';
                                            }
                                        } else {
                                            echo 'checked';
                                        }
                                       ?>>
                                    No
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="teaching_modules_availability"  <?php if (isset($final_special_monitoring_detail_array['training_status']) && $final_special_monitoring_detail_array['training_status'] == '2') { echo 'checked'; } ?>>
                                    Yes
                                </label>
                            </div>
                        </div>
                    </div>

                    <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Children Review <small class="display-block">Fill up the fields given below</small></h5>
                    <?php
                    if(isset($final_special_monitoring_detail_array['children']) && count($final_special_monitoring_detail_array['children']) > 0) {
                        foreach($final_special_monitoring_detail_array['children'] as $key => $children_details) {
                            ?>
                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="">&nbsp;</label>
                                        <input type="checkbox" name="child_survey_id_selected[<?php echo $key;?>]" id="child_survey_id_selected_<?php echo $key;?>" value="<?php echo $children_details['child_survey_id'];?>" <?php echo (isset($children_details['child_survey_id_selected']) && !empty($children_details['child_survey_id_selected'])) ? 'checked' : ''; ?> />
                                        <input type="hidden" name="child_survey_id[]" value="<?php echo $children_details['child_survey_id'];?>" />
                                        <input type="hidden" name="survey_id[]" value="<?php echo $children_details['survey_id'];?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="">&nbsp;</label>
                                        <?php echo $children_details['child_name'];?> (S.No.: <?php echo $children_details['child_sno'];?>)
                                        <input type="hidden" name="child_name[]" value="<?php if(isset($children_details['child_name'])) {echo $children_details['child_name']; } else { echo '';}?>" />
                                        <input type="hidden" name="child_sno[]" value="<?php if(isset($children_details['child_sno'])) {echo $children_details['child_sno']; } else { echo '';}?>" />
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="followup_status_<?php echo $key;?>">Follow Up Status</label>
                                        <select type="text" class="form-control select" id="followup_status_<?php echo $key;?>" name="followup_status[]">
                                            <option value="">Select Follow Up Status</option>
                                            <?php
                                            if (isset($si_followup_status) && !empty($si_followup_status)) {
                                                foreach ($si_followup_status as $followup_status) {
                                                    if (isset($children_details['last_followup_status']) && $children_details['last_followup_status'] == $followup_status['OoscDropdownContent']['odrc_id']) {
                                                        echo '<option selected value="' . $followup_status['OoscDropdownContent']['odrc_id'] . '">' . $followup_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $followup_status['OoscDropdownContent']['odrc_id'] . '">' . $followup_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="learning_progress_<?php echo $key;?>">Learning Progress (Grade)</label>
                                        <select type="text" class="form-control select" id="learning_progress_<?php echo $key;?>" name="learning_progress[]">
                                            <option value="">Select Grade</option>
                                            <?php
                                            if (isset($si_learning_progress_grade) && !empty($si_learning_progress_grade)) {
                                                foreach ($si_learning_progress_grade as $learning_progress_grade) {
                                                    if (isset($children_details['learning_progress']) && $children_details['learning_progress'] == $learning_progress_grade['OoscDropdownContent']['odrc_id']) {
                                                        echo '<option selected value="' . $learning_progress_grade['OoscDropdownContent']['odrc_id'] . '">' . $learning_progress_grade['OoscDropdownValue']['odv_value'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $learning_progress_grade['OoscDropdownContent']['odrc_id'] . '">' . $learning_progress_grade['OoscDropdownValue']['odv_value'] . '</option>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo $norecord;
                    }
                    ?>

                    <div class="row">
                        <div class="col-sm-12 mt-20 mb-20 text-center">
                            <input type="hidden" name="school_code" value="<?php if(isset($final_special_monitoring_detail_array['school_code'])) {echo $final_special_monitoring_detail_array['school_code']; } else { echo '';}?>" />
                            <input type="hidden" name="special_training_center_monitoring_id" value="<?php if(isset($final_special_monitoring_detail_array['special_training_center_monitoring_id'])) {echo $final_special_monitoring_detail_array['special_training_center_monitoring_id']; } else { echo '';}?>" />
                            <input type="hidden" name="form_id" value="<?php if(isset($final_special_monitoring_detail_array['form_id'])) {echo $final_special_monitoring_detail_array['form_id']; } else { echo '';}?>" />
                            <input type="hidden" name="school_name" value="<?php if(isset($final_special_monitoring_detail_array['school_name'])) {echo $final_special_monitoring_detail_array['school_name']; } else { echo '';}?>" />
                            
                            
                            <?php
                            echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'specialTrainingCenterList'), array('class' => 'btn btn-default mr-10'));
                            //Showing the save button only if there is children.
                            if(!isset($norecord) || empty($norecord)) {
                                ?>
                                <input type="submit" class="btn btn-success" name="submit" id="submit" value="Save and Finish" onclick="validation()" />
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</form>
<script>
    //To validate the required field
    function validation() {
        if ($('#form_special_training').valid()) {
            return true;
        }
        return false;
    }
    <?php
    //BOC: Code to automatically check/uncheck checkbox based on the value of dropdown in the children. By Akash Roshan On 30-November-2020
    ?>
    $(document).on('change', 'select[id^=followup_status_], select[id^=learning_progress_]', function () {
        //Fetching the index
        var field_name = $(this).attr('id');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        
        //Fetching the valua of both followup_status_ and learning_progress_
        var followup_status_value = $('#followup_status_'+index).val();
        var learning_progress_value = $('#learning_progress_'+index).val();
        
        //Code to check and uncheck checkbox based on dropdown values.
        if(followup_status_value != '' || learning_progress_value != ''){
            $('#child_survey_id_selected_'+index).prop('checked', true).trigger('change');
        } else {
            $('#child_survey_id_selected_'+index).prop('checked', false).trigger('change');
        }
    });
    <?php
    //EOC: Code to automatically check/uncheck checkbox based on the value of dropdown in the children. By Akash Roshan On 30-November-2020
    ?>
    <?php
    //BOC: Showing "Save and Finish" button if user have filled atleast one children survey. By Akash Roshan On 30-November-2020
    ?>
    //for first time loading
    $(document).ready(function() {
        var show_save_button = false;
        $("input:checkbox[id^=child_survey_id_selected_]").each(function(){
            if($(this).is(":checked")){
                show_save_button = true;
            }
        });
        if(show_save_button) {
            $('#submit').show();
        } else {
            $('#submit').hide();
        }
    });
    //if checkbox value is change
    $(document).on('change', 'input:checkbox[id^=child_survey_id_selected_]', function () {
        var show_save_button = false;
        $("input:checkbox[id^=child_survey_id_selected_]").each(function(){
            if($(this).is(":checked")){
                show_save_button = true;
            }
        });
        if(show_save_button) {
            $('#submit').show();
        } else {
            $('#submit').hide();
        }
    });
    <?php
    //EOC: Showing "Save and Finish" button if user have filled atleast one children survey. By Akash Roshan On 30-November-2020
    ?>
</script>
<?php 
    //Adding scripts of data-picker
    echo $this->Html->script(array(
        'Plugins/pickers/anytime.min.js',
        'pages/picker_date.js',
        'Plugins/pickers/pickadate/picker.js',
        'Plugins/pickers/pickadate/picker.date.js',
        'picker_date.js',
        'Plugins/pickers/pickadate/picker.time.js',
    ));
?>
