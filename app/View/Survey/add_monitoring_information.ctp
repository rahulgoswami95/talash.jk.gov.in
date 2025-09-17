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

<form name="form_monitoring" id="form_monitoring" class="validateJs" method="post" enctype="multipart/form-data">
    <?php echo $this->MyForm->csrfField();?>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">

                    <!--OOSC Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold">OOSC Details <small class="display-block">OOSC details are given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Household Code</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_household_code']; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">S.No. of Child</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_sno']; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Child Name</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_child_name']; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Father's Name</label>
                                <span class="text-semibold"><?php echo $children_detail['OoscChildrenTempDetail']['ocd_father_name']; ?></span>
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
                                    echo!empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']] : 'NA';
                                    ?>/ <?php echo!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] : 'NA';
                                    ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Date of Birth / Age</label>
                                <span class="text-semibold"><?php echo!empty($children_detail['OoscChildrenTempDetail']['ocd_dob']) ? date("d-M-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])) : 'NA'; ?> / <?php echo!empty($children_detail['OoscChildrenTempDetail']['ocd_age']) ? $children_detail['OoscChildrenTempDetail']['ocd_age'] . ' Yr(s).' : 'NA'; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Verification Source of DoB</label>
                                <span class="text-semibold"><?php
                                    echo!empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']] : 'NA';
                                    ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Gender</label>
                                <span class="text-semibold"><?php echo ($children_detail['OoscChildrenTempDetail']['ocd_gender'] == '1') ? 'Male' : (($children_detail['OoscChildrenTempDetail']['ocd_gender'] == '2') ? 'Female' : 'Transgender') ; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Marital Status</label>
                                <span class="text-semibold"><?php echo!empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_marital_status']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_marital_status']] : 'NA'; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block">Child Disability</label>
                                <span class="text-semibold"><?php echo!empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_disability_type']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_disability_type']] : 'NA'; ?></span>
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
                    <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Monitoring/Follow up of the child educational status <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="followup_status">Follow Up Status<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="followup_status" name="followup_status" data-rule-mandatory="true">
                                    <option value="">Select Follow Up Status</option>
                                    <?php
                                    if (isset($mi_followup_status) && !empty($mi_followup_status)) {
                                        foreach ($mi_followup_status as $followup_status) {
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) && $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] == $followup_status['OoscDropdownContent']['odrc_id']) {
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

                        <!--This field will be there only for Home Based CWSN Monitoring-->
                        <?php
                        //BOC: Showing the "Is child received learning materials ? " only in the homebased-cwsn-case. By Akash On 28-Nov-2020
                        if(isset($this->params->pass[1]) && $this->params->pass[1] == 'HomeBased') {
                        ?>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="received_learning_material">Is child received learning materials ?<span class="text-danger"> *</span></label>
                                    <label class="radio-inline">
                                        <input type="radio" name="received_learning_material" value="1" <?php 
                                            //BOC: Made changes to select the value in edit mode. And if not found then by default selecting 'No'. By Akash Roshan On 28-November-2020 PM ID: 119819
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'])) {
                                                if($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'] == '1') {
                                                    echo 'checked';
                                                }
                                            } else {
                                                echo 'checked';
                                            }
                                            //BOC: Made changes to select the value in edit mode. And if not found then by default selecting 'No'. By Akash Roshan On 28-November-2020 PM ID: 119819
                                           ?>>
                                        No
                                    </label>

                                    <label class="radio-inline">
                                        <input type="radio" name="received_learning_material" value="2" <?php 
                                            //BOC: Made changes to select the value in edit mode. By Akash Roshan On 28-November-2020 PM ID: 119819
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'])) {
                                                if($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'] == '2') {
                                                    echo 'checked';
                                                }
                                            }
                                            //EOC: Made changes to select the value in edit mode. By Akash Roshan On 28-November-2020 PM ID: 119819
                                            ?>>
                                        Yes
                                    </label>
                                </div>
                            </div>
                        <?php
                        }
                        //EOC: Showing the "Is child received learning materials ? " only in the homebased-cwsn-case. By Akash On 28-Nov-2020
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="learning_progress">Learning Progress (Grade)<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="learning_progress" name="learning_progress" data-rule-mandatory="true">
                                    <option value="">Select Grade</option>
                                    <?php
                                    if (isset($mi_learning_progress_grade) && !empty($mi_learning_progress_grade)) {
                                        foreach ($mi_learning_progress_grade as $learning_progress_grade) {
                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) && $children_detail['OoscChildrenTempDetail']['ocd_learning_progress'] == $learning_progress_grade['OoscDropdownContent']['odrc_id']) {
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

                    <div class="row">
                        <div class="col-sm-12 mt-20 mb-20 text-center">
                            <?php 
                            echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'childrenList'), array('class' => 'btn btn-default mr-10'));
                            ?>
                            <input type="submit" class="btn btn-success" name="submit" id="submit" value="Save and Finish" />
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
        if ($('#form_monitoring').valid()) {
            return true;
        }
        return false;
    }
</script>
