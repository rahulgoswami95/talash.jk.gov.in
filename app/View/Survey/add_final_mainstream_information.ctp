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

<form name="form_mainstreaming" id="form_mainstreaming" class="validateJs" method="post" enctype="multipart/form-data">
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
                                    echo !empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']] : 'NA';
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
                                    echo !empty($dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']]) ? $dropdownContentList[$children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']] : 'NA';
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
                    <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Final Mainstreaming in next session <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="enrolment_school_code">U-DISE code of school<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" id="enrolment_school_code" name="enrolment_school_code" data-rule-mandatory="true" value="<?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code'])) echo $children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code'];?>"/>
                                <label id="school-code-error" class="error" for="oosc"></label>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="enrolment_school_name">Name of School<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" readonly="true" id="enrolment_school_name" name="enrolment_school_name" data-rule-mandatory="true" value="<?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name'])) echo $children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name'];?>"/>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12 mt-20 mb-20 text-center">
                            <?php 
                            echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'childrenList'), array('class' => 'btn btn-default mr-10'));
                            ?>
                            <input type="submit" class="btn btn-success" name="submit" id="submit" value="Save and Finish" onclick="validation()" />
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
        if ($('#form_mainstreaming').valid()) {
            return true;
        }
        return false;
    }
    
    //BOC: Populating the school name by the udise code filled by user during enrollment. By Akash Roshan On 11-November-2020 PM ID: 119823
    $(document).on('change', '#enrolment_school_code', function () {
        var dise_code = $(this).val();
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
                        $('#enrolment_school_name').val(data.success.school_name);
                        $("#school-code-error").hide();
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
</script>
