
<div class="panel panel-white">
	<ul class="stepy-header">
		<li style="cursor: default;" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_id'])){?> class="validated" <?php } ?>>
			<div><i class="icon-user"></i></div>
			<span>Identification</span>
		</li>
                <li style="cursor: default;" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] == '1'){?> class="validated" <?php } ?>>
			<div><i class="icon-stack2"></i></div>
			<span>Planning for Enrolment</span>
		</li>
		<li style="cursor: default;" <?php if(isset($children_detail['OoscHouseholdTempDetails']['ohd_approval_status']) && ($children_detail['OoscHouseholdTempDetails']['ohd_approval_status'] == '2' || $children_detail['OoscHouseholdTempDetails']['ohd_approval_status'] == '3')  ){?> class="validated" <?php } ?> >
			<div><i class="icon-user-check"></i></div>
			<span>Data Approval/Disapproval</span>
		</li>
		<li style="cursor: default;" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] == '1'){?> class="validated" <?php } ?>>
			<div><i class="icon-paste2"></i></div>
			<span>Enrolment</span>
		</li>
		<li style="cursor: default;" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) && ($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == '316' || $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == '317' || $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == '318' || $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == '319' || $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == '320' || $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == '321')){?> class="validated" <?php } ?>>
			<div><i class="icon-stack3"></i></div>
			<span>Monitoring</span>
		</li>
		<li style="cursor: default;" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) && $children_detail['OoscChildrenTempDetail']['ocd_mainstream_status'] == '1'){?> class="validated" <?php } ?>>
			<div><i class="icon-star-full2"></i></div>
			<span>Mainstreaming</span>
		</li>
	</ul>
</div>

<form name="form_planning" id="form_planning" class="validateJs" method="post" enctype="multipart/form-data">
    <?php echo $this->MyForm->csrfField();?>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">

                    <!--OOSC Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold">OOSC Details <small class="display-block">OOSC Details are given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Household Code</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_household_code'];?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">S.No. of Child</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_sno'];?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Child Name</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_child_name'];?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Father's Name</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_father_name'];?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Mother's Name</label>
                                <span class="text-semibold"><?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_mother_name']) && $children_detail['OoscChildrenTempDetail']['ocd_mother_name'] != ''){ echo $children_detail['OoscChildrenTempDetail']['ocd_mother_name']; }else{ echo "N/A"; } ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Aadhaar Status/Number</label>
                                <span class="text-semibold">
                                    <?php
                                    echo !empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']] : 'NA';
                                    ?>/ <?php echo !empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] : 'NA'; 
                                ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Date of Birth / Age</label>
                                <span class="text-semibold"><?php echo !empty($children_detail['OoscChildrenTempDetail']['ocd_dob']) ? date("d-M-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])) : 'NA'; ?> / <?php
                                    echo !empty($children_detail['OoscChildrenTempDetail']['ocd_age']) ? $children_detail['OoscChildrenTempDetail']['ocd_age'] . ' Yr(s).' : 'NA'; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Verification Source of DoB</label>
                                <span class="text-semibold"><?php
                                    echo !empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']] : 'NA';
                                    ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Gender</label>
                                <span class="text-semibold"><?php echo ($children_detail['OoscChildrenTempDetail']['ocd_gender'] == '1') ? 'Male' : (($children_detail['OoscChildrenTempDetail']['ocd_gender'] == '2') ? 'Female' : 'Transgender'); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Marital Status</label>
                                <span class="text-semibold"><?php echo !empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_marital_status']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_marital_status']] : 'NA'; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Child Disability</label>
                                <span class="text-semibold"><?php echo !empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_disability_type']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_disability_type']] : 'NA'; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row text-center mt-20">
                        <a href="<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addChildrenInformation', 'show', $children_detail['OoscHouseholdTempDetails']['ohd_id'], $children_detail['OoscChildrenTempDetail']['ocd_id'])); ?>" target="_blank" class="btn btn-primary heading-btn">View All Details</a>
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
                    <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Status of Enrolment / Re-Enrolment of OOSC in current session <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="where_enrol">Enrolment Status<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="where_enrol" name="where_enrol" data-rule-mandatory="true">
                                    <option value="">Select Enrolment Status</option>
                                    <?php
                                    if (isset($ei_where_enrol) && !empty($ei_where_enrol)) {
                                        foreach ($ei_where_enrol as $id => $where_enrol) {
                                            //BOC: Modified code for displaying enrollment options based on new validations. By Saurav Choudhary on 22-Jun-2021
                                            if(isset($children_detail['OoscChildrenTempDetail']['ocd_age']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_age'])){
                                                //for age group >=3 & <=5
                                                if($children_detail['OoscChildrenTempDetail']['ocd_age'] >= 3 && $children_detail['OoscChildrenTempDetail']['ocd_age'] <= 5 ){
                                                    if(in_array($where_enrol['OoscDropdownContent']['odrc_id'], [267, 268])){
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] == $where_enrol['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                            } else {
                                                echo '<option value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                            }
                                        }
                                    }
                                                //for age >= 6
                                                else {
                                                    //for age >=6 & <=14
                                                    if($children_detail['OoscChildrenTempDetail']['ocd_age'] >= 6 && $children_detail['OoscChildrenTempDetail']['ocd_age'] <= 14){
                                                        if(in_array($where_enrol['OoscDropdownContent']['odrc_id'], [ 272, 274, 275, 276, 370])){
                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] == $where_enrol['OoscDropdownContent']['odrc_id']) {
                                                                echo '<option selected value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            } else {
                                                                echo '<option value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            }
                                                        }
                                                    }
                                                    //for age >=6 & <=18
                                                    if($children_detail['OoscChildrenTempDetail']['ocd_age'] >= 6 && $children_detail['OoscChildrenTempDetail']['ocd_age'] <= 18){
                                                        if(in_array($where_enrol['OoscDropdownContent']['odrc_id'], [ 269, 270, 273, 279])){
                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] == $where_enrol['OoscDropdownContent']['odrc_id']) {
                                                                echo '<option selected value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            } else {
                                                                echo '<option value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            }
                                                        }
                                                    }
                                                    //for age >=11 & <=18 and gender female
                                                    if($children_detail['OoscChildrenTempDetail']['ocd_age'] >= 11 && $children_detail['OoscChildrenTempDetail']['ocd_age'] <= 18 && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == 2){
                                                        if(in_array($where_enrol['OoscDropdownContent']['odrc_id'], [ 271])){
                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] == $where_enrol['OoscDropdownContent']['odrc_id']) {
                                                                echo '<option selected value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            } else {
                                                                echo '<option value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            }
                                                        }
                                                    }
                                                    //for age >14 & <=18 
                                                    if($children_detail['OoscChildrenTempDetail']['ocd_age'] > 14 && $children_detail['OoscChildrenTempDetail']['ocd_age'] <= 18){
                                                        if(in_array($where_enrol['OoscDropdownContent']['odrc_id'], [ 277, 278])){
                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] == $where_enrol['OoscDropdownContent']['odrc_id']) {
                                                                echo '<option selected value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            } else {
                                                                echo '<option value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                            }
                                                        }
                                                    }
                                                }
                                                //adding option 281 i.e. 'child could not take addmission' for every child
                                                if(in_array($where_enrol['OoscDropdownContent']['odrc_id'], [281])){
                                                    if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] == $where_enrol['OoscDropdownContent']['odrc_id']) {
                                                        echo '<option selected value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $where_enrol['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol['OoscDropdownValue']['odv_value'] . '</option>';
                                                    }
                                                }
                                            }
                                            //EOC: Modified code for displaying enrollment options based on new validations. By Saurav Choudhary on 22-Jun-2021
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <?php
                        $where_enrol_dependent_disable = 'disabled';
                        if(isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && in_array($children_detail['OoscChildrenTempDetail']['ocd_where_enrol'], array('270', '275', '276', '370'))) {
                            $where_enrol_dependent_disable = '';
                        }
                        
                        ?>
                        
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="where_enrol_duration">Special Training Duration<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="where_enrol_duration" name="where_enrol_duration" data-rule-mandatory="true" <?php echo $where_enrol_dependent_disable; ?>>
                                    <option value="">Select Duration</option>
                                    <?php
                                    if (isset($ei_where_enrol_duration) && !empty($ei_where_enrol_duration)) {
                                        foreach ($ei_where_enrol_duration as $where_enrol_duration) {
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) && $children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration'] == $where_enrol_duration['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="' . $where_enrol_duration['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                            } else {
                                                echo '<option value="' . $where_enrol_duration['OoscDropdownContent']['odrc_id'] . '">' . $where_enrol_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="enrolment_school_code">U-DISE code of school<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" id="enrolment_school_code" name="enrolment_school_code" data-rule-mandatory="true" value="<?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_dise_code'])) echo $children_detail['OoscChildrenTempDetail']['ocd_dise_code'];?>"/>
                                <label id="school-code-error" class="error" for="oosc"></label>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="enrolment_school_name">Name of School<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" readonly="true" id="enrolment_school_name" name="enrolment_school_name" data-rule-mandatory="true" value="<?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'])) echo $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'];?>"/>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="enrolment_class">Class in which child got admission<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="enrolment_class" name="enrolment_class" data-rule-mandatory="true">
                                    <option value="">Select Class</option>
                                    <?php
                                    if (isset($ei_enrol_class) && !empty($ei_enrol_class)) {
                                        foreach ($ei_enrol_class as $enrol_class) {
                                            //added changes to replace the labels with the values instead for classes. By Saurav Choudhary on 19-Jan-2022. Bug #127320
                                            //if($enrol_class['OoscDropdownValue']['odv_value'] == '1-Pre-School'){
                                            if($enrol_class['OoscDropdownContent']['odrc_id'] == 282){
                                                if($children_detail['OoscChildrenTempDetail']['ocd_age'] < 4){
                                                    //Don't show this option
                                                }else{
                                                    if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] == $enrol_class['OoscDropdownContent']['odrc_id']) {
                                                        echo '<option selected value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
                                                    }
                                                }
                                            }else{
                                                $selected_option_splitted = explode(" ", trim($enrol_class['OoscDropdownValue']['odv_value']));
                                                $selected_class = $selected_option_splitted[1];
                                                $selected_class_cal = $selected_class + 4;
                                                if($selected_class_cal > $children_detail['OoscChildrenTempDetail']['ocd_age']){
                                                    //Don't show this option
                                                }else{
                                                    if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] == $enrol_class['OoscDropdownContent']['odrc_id']) {
                                                        echo '<option selected value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
                                                    }
                                                }
                                            }
                                            
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="admission_number">Admission Number <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" id="admission_number" name="admission_number" data-rule-mandatory="true" value="<?php echo isset($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_number'] : '';?>"/>
                            </div>
                        </div>
                    </div>

                    <!--This element will be shown only if Option 15 Child could not take admission is selected as Enrolment Status-->
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="admission_date">Date of admission <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control pickadate-accessibility" id="admission_date" name="admission_date" data-rule-mandatory="true" value="<?php echo isset($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? date("d-M-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_admission_date'])) : '';?>" readonly/>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="no_admission_reason">Reason for No Admission<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="no_admission_reason" name="no_admission_reason" data-rule-mandatory="true">
                                    <option value="">Select Reason</option>
                                    <?php
                                    if (isset($ei_no_admission_reason) && !empty($ei_no_admission_reason)) {
                                        foreach ($ei_no_admission_reason as $no_admission_reason) {
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason'] == $no_admission_reason['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="' . $no_admission_reason['OoscDropdownContent']['odrc_id'] . '">' . $no_admission_reason['OoscDropdownValue']['odv_value'] . '</option>';
                                            } else {
                                                echo '<option value="' . $no_admission_reason['OoscDropdownContent']['odrc_id'] . '">' . $no_admission_reason['OoscDropdownValue']['odv_value'] . '</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12 mt-20 mb-20 text-center">
                            <?php echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'childrenList'), array('class' => 'btn btn-default mr-10'));?>
                            <input type="submit" class="btn btn-success" name="submit" id="submit" value="Save and Finish"  onclick="return validation();" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php 
//BOC: Adding all scripts of date-picker. By Akash Roshan On 24-November-2020 PM ID: 119823
echo $this->Html->script(array(
    'Plugins/pickers/anytime.min.js',
    'pages/picker_date.js',
    'Plugins/pickers/pickadate/picker.js',
    'Plugins/pickers/pickadate/picker.date.js',
    'picker_date.js',
    'Plugins/pickers/pickadate/picker.time.js',
));
//EOC: Adding all scripts of date-picker. By Akash Roshan On 24-November-2020 PM ID: 119823
?>
<script>
    //BOC: Setting the date-picker. By Akash Roshan On 24-November-2020 PM ID: 119823
    if ($('.pickadate-accessibility').length > 0) {
        $('.pickadate-accessibility').pickadate({
            labelMonthNext: 'Go to the next month',
            labelMonthPrev: 'Go to the previous month',
            labelMonthSelect: 'Pick a month from the dropdown',
            labelYearSelect: 'Pick a year from the dropdown',
            selectMonths: true,
            selectYears: true,
            format: "dd-mmm-yyyy",
        });
    }
    //EOC: Setting the date-picker. By Akash Roshan On 24-November-2020 PM ID: 119823
    
    //To validate the required field
    function validation() {
        if ($('#form_planning').valid()) {
            return true;
        }
        return false;
    }

    //BOC: Populating the school name by the udise code filled by user during enrollment. By Akash Roshan On 11-November-2020 PM ID: 119823
    $(document).on('change', '#enrolment_school_code', function () {
        var dise_code = $(this).val();
        var where_enrol_value = $("#where_enrol").val();
        if (dise_code != '') {
            //Fetching the school name by Ajax and showing the school name.
            //Show loader and its overlay
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'getSchoolDetailsByDiseCodeAndUserType')); ?>",
                data: 'diseCode=' + dise_code,
                dataType: 'json',
                complete: function () {
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                },
                success: function (data) {
                    if(data.error.message) {
                        $('#enrolment_school_name').val('');
                        $("#school-code-error").show();
			$("#school-code-error").html(data.error.message);
                    } else if(data.success.message){
                        //if enrolment status is selected as STP but dise code entered is for non-stp school, show error
                        //if enrollment status is selected as STP Residential course (275 for residential stp)
                        if(where_enrol_value == 275 && data.success.stp_status != 242){
                            $('#enrolment_school_name').val('');
                            $("#school-code-error").show();
                            $("#school-code-error").html('Please enter the U-DISE code which belongs to Residential STP Center or change the Enrolment status');
                        } 
                        //if enrollment status is selected as STP Non-Residential course (276 for non-residential stp)          
                        else if(where_enrol_value == 276 && data.success.stp_status != 243){
                            $('#enrolment_school_name').val('');
                            $("#school-code-error").show();
                            $("#school-code-error").html('Please enter the U-DISE code which belongs to Non-Residential STP Center or change the Enrolment status');
                        } else {
                        $('#enrolment_school_name').val(data.success.school_name);
                        $("#school-code-error").hide();
                    }
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {

                }
            });
        } else {
            //resetting the school name.
            $('#enrolment_school_name').val('');
        }
    });
    //EOC: Populating the school name by the udise code filled by user. By Akash Roshan On 11-November-2020 PM ID: 119823
    
    //BOC: Enabling and disabling the dependent fields upon the value of "Enrolment Status" dropdown. By Akash Roshan On 11-November-2020 PM ID: 119823
    $(document).on('change', '#where_enrol', function () {
        //reset the U-DISE code input field
        $("#enrolment_school_code").val('');
        //Selected value is "Child could not take admission"
        if(this.value == '281') {
            $('#no_admission_reason').prop("disabled", false);
            $('#enrolment_school_code').prop("disabled", true);
            $('#enrolment_school_name').prop("disabled", true);
            $('#enrolment_class').prop("disabled", true);
            $('#admission_date').prop("disabled", true);
            $('#admission_number').prop("disabled", true);
            
            $('select[name=where_enrol_duration]').prop("disabled", true);
            $('select[name=where_enrol_duration]').val("");
            $('select[name=where_enrol_duration]').trigger('change');
            
        } else {
            $('#no_admission_reason').prop("disabled", true);
            $('#enrolment_school_code').prop("disabled", false);
            $('#enrolment_school_name').prop("disabled", false);
            $('#enrolment_class').prop("disabled", false);
            $('#admission_date').prop("disabled", false);
            $('#admission_number').prop("disabled", false);
            
            if(this.value == '270' || this.value == '275' || this.value == '276' || this.value == '370'){
                $('select[name=where_enrol_duration]').prop("disabled", false);
            } else {
                $('select[name=where_enrol_duration]').prop("disabled", true);
                $('select[name=where_enrol_duration]').val("");
                $('select[name=where_enrol_duration]').trigger('change');
            }
        }
    });
    $(document).ready(function(){
        if($('#where_enrol').val() == '281') {
            $('#no_admission_reason').prop("disabled", false);
            $('#enrolment_school_code').prop("disabled", true);
            $('#enrolment_school_name').prop("disabled", true);
            $('#enrolment_class').prop("disabled", true);
            $('#admission_date').prop("disabled", true);
            $('#admission_number').prop("disabled", true);
            
            $('select[name=where_enrol_duration]').prop("disabled", true);
            $('select[name=where_enrol_duration]').val("");
            $('select[name=where_enrol_duration]').trigger('change');
            
        } else {
            $('#no_admission_reason').prop("disabled", true);
            $('#enrolment_school_code').prop("disabled", false);
            $('#enrolment_school_name').prop("disabled", false);
            $('#enrolment_class').prop("disabled", false);
            $('#admission_date').prop("disabled", false);
            $('#admission_number').prop("disabled", false);
            
            if($('#where_enrol').val() == '270' || $('#where_enrol').val() == '275' || $('#where_enrol').val() == '276' || $('#where_enrol').val() == '370'){
                $('select[name=where_enrol_duration]').prop("disabled", false);
            } else {
                $('select[name=where_enrol_duration]').prop("disabled", true);
                $('select[name=where_enrol_duration]').val("");
                $('select[name=where_enrol_duration]').trigger('change');
            }
        }
    });
    //EOC: Enabling and disabling the dependent fields upon the value of "Enrolment Status" dropdown. By Akash Roshan On 11-November-2020 PM ID: 119823
</script>
