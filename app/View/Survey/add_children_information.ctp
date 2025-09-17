<style>
    <?php
    //BOC: Added css to show to only show the details for the review purpose and not provide the edit functionality. By Akash Roshan On 28-November-2020 PM ID: 119820
    if(isset($is_show_children_page) && $is_show_children_page == true) {
    ?>
        .form-group {
            pointer-events:none;
        }
        #child_top_div .select2 {
            width: auto !important;
            min-width: 200px;
        }
    <?php
    }
    //BOC: Added css to show to only show the details for the review purpose and not provide the edit functionality. By Akash Roshan On 28-November-2020 PM ID: 119820
    ?>
    
    .form-control[readonly] {
        cursor: not-allowed;
    }
    .picker {
        top: 0px;
        position: absolute;
    }
    
    .picker__footer {
        display: none !important;
    }
    /*Added CSS to show the validation errors below the dropdowns, because without it was showing besides it.*/
    label.error {
        display: block;
    }
    .pickadate-accessibility {
        cursor: pointer !important;
    }
        
    #household_table td .picker.picker--opened {
        position: fixed;
        top: 25%;
        left: 0;
        right: 0;
        margin: 0 auto;
        width: 300px;
    }
</style>

<!--OOSC Progress Display-->
<?php if(isset($show_only_for_this_child)){ ?>
<?php 
if(isset($children_details)){
    foreach($children_details as $children_detail) {
        if(isset($show_only_for_this_child) && $show_only_for_this_child != $children_detail['OoscChildrenTempDetail']['ocd_id']){
            //skip this child
	}else{
?>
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
<?php 
        }  
    }
}
?>
<?php } ?>

<div class="panel panel-default add-campaign-panel" id="outer_top_div">
    <div class="panel-body">
        <div class="default_layout" id="child_top_div">
            <div class="default_step">
                <?php 
                echo $this->Html->script(array(
                    'Plugins/pickers/anytime.min.js',
                    'pages/picker_date.js',
                    'Plugins/pickers/pickadate/picker.js',
                    'Plugins/pickers/pickadate/picker.date.js',
                    'picker_date.js',
                    'Plugins/pickers/pickadate/picker.time.js',
                    ));
                if(count($survey_details) > 0)  {
                ?>
                    <form name="form_household" id="form_household" class="validateJs" enctype="multipart/form-data">
                        <?php echo $this->MyForm->csrfField();?>
                        <!--OOSC Details-->
                        <?php //BOC: Added hidden fields of household details so that we can save the children details by the postSurveyDetails API. By Akash Roshan On 08-November-2020 PM ID: 119819 ?>
                        <input type="hidden" name="survey_year" id="survey_year" value="<?php echo $survey_year;?>" />
                        <input type="hidden" name="approval_status" id="approval_status" value="<?php echo $new_approval_status;?>" />
                        <input type="hidden" name="habitation" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_habitation_id'];?>">
                        <input type="hidden" name="school_code" value="<?php echo $school_code;?>">
                        <!--<input type="hidden" name="surveyor_name" value="<?php //echo $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name'];?>">-->
                        <!--<input type="hidden" name="surveyor_designation" value="<?php //echo $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation'];?>">-->
                        <!--<input type="hidden" name="surveyor_mobile" value="<?php //echo $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile'];?>">-->
                        <input type="hidden" name="main_household_code_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_code'];?>">
                        <input type="hidden" name="household_head_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_head'];?>">
                        <input type="hidden" name="gender_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'];?>">
                        <input type="hidden" name="household_mobile1_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1'];?>">
                        <input type="hidden" name="household_mobile2_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2'];?>">
                        <input type="hidden" name="marital_status_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_marital_status'];?>">
                        <input type="hidden" name="religion_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_religion'];?>">
                        <input type="hidden" name="social_group_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_social_group'];?>">
                        <input type="hidden" name="main_occupation_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_main_occupation'];?>">
                        <input type="hidden" name="is_in_bpl_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl'];?>">
                        <input type="hidden" name="total_male_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_male_members'];?>">
                        <input type="hidden" name="total_female_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_female_members'];?>">
                        <input type="hidden" name="total_transgender_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_transgender_members'];?>">
                        <input type="hidden" name="total_members_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_total_members'];?>">
                        
                        <?php //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805) ?>
                        <input type="hidden" name="3_5_years_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'];?>">
                        <input type="hidden" name="6_10_years_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members'];?>">
                        <input type="hidden" name="11_13_years_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members'];?>">
                        <input type="hidden" name="14_15_years_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members'];?>">
                        <input type="hidden" name="16_17_years_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members'];?>">
                        <input type="hidden" name="18_plus_years_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'];?>">
                        
                        <!--BOC - Hidden fields added by Harsh Agarwal required for OOSC Jharkhand - added on 24-Nov-2020-->
                        <input type="hidden" name="is_migrated_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'];?>">
                        <input type="hidden" name="population_boys_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'];?>">
                        <input type="hidden" name="population_girls_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'];?>">
                        <input type="hidden" name="govt_boys_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'];?>">
                        <input type="hidden" name="govt_girls_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'];?>">
                        <input type="hidden" name="pvt_boys_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'];?>">
                        <input type="hidden" name="pvt_girls_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'];?>">
                        <input type="hidden" name="non_boys_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'];?>">
                        <input type="hidden" name="non_girls_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'];?>">						
                        <input type="hidden" name="oosc_boys_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'];?>">
                        <input type="hidden" name="oosc_girls_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'];?>">
                        <input type="hidden" name="drop_boys_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'];?>">
                        <input type="hidden" name="drop_girls_35_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'];?>">

                        <input type="hidden" name="population_boys_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'];?>">
                        <input type="hidden" name="population_girls_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'];?>">
                        <input type="hidden" name="govt_boys_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'];?>">
                        <input type="hidden" name="govt_girls_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'];?>">
                        <input type="hidden" name="pvt_boys_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'];?>">
                        <input type="hidden" name="pvt_girls_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'];?>">
                        <input type="hidden" name="non_boys_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'];?>">
                        <input type="hidden" name="non_girls_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'];?>">						
                        <input type="hidden" name="oosc_boys_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'];?>">
                        <input type="hidden" name="oosc_girls_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'];?>">
                        <input type="hidden" name="drop_boys_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'];?>">
                        <input type="hidden" name="drop_girls_610_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'];?>">

                        <input type="hidden" name="population_boys_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'];?>">
                        <input type="hidden" name="population_girls_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'];?>">
                        <input type="hidden" name="govt_boys_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'];?>">
                        <input type="hidden" name="govt_girls_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'];?>">
                        <input type="hidden" name="pvt_boys_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'];?>">
                        <input type="hidden" name="pvt_girls_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'];?>">
                        <input type="hidden" name="non_boys_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'];?>">
                        <input type="hidden" name="non_girls_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'];?>">						
                        <input type="hidden" name="oosc_boys_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'];?>">
                        <input type="hidden" name="oosc_girls_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'];?>">
                        <input type="hidden" name="drop_boys_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'];?>">
                        <input type="hidden" name="drop_girls_1113_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'];?>">

                        <input type="hidden" name="population_boys_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'];?>">
                        <input type="hidden" name="population_girls_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'];?>">
                        <input type="hidden" name="govt_boys_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'];?>">
                        <input type="hidden" name="govt_girls_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'];?>">
                        <input type="hidden" name="pvt_boys_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'];?>">
                        <input type="hidden" name="pvt_girls_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'];?>">
                        <input type="hidden" name="non_boys_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'];?>">
                        <input type="hidden" name="non_girls_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'];?>">						
                        <input type="hidden" name="oosc_boys_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'];?>">
                        <input type="hidden" name="oosc_girls_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'];?>">
                        <input type="hidden" name="drop_boys_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'];?>">
                        <input type="hidden" name="drop_girls_1415_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'];?>">

                        <input type="hidden" name="population_boys_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'];?>">
                        <input type="hidden" name="population_girls_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'];?>">
                        <input type="hidden" name="govt_boys_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'];?>">
                        <input type="hidden" name="govt_girls_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'];?>">
                        <input type="hidden" name="pvt_boys_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'];?>">
                        <input type="hidden" name="pvt_girls_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'];?>">
                        <input type="hidden" name="non_boys_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'];?>">
                        <input type="hidden" name="non_girls_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'];?>">						
                        <input type="hidden" name="oosc_boys_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'];?>">
                        <input type="hidden" name="oosc_girls_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'];?>">
                        <input type="hidden" name="drop_boys_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'];?>">
                        <input type="hidden" name="drop_girls_1617_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'];?>">
						
						<!--EOC - Hidden fields added by Harsh Agarwal required for OOSC Jharkhand - added on 24-Nov-2020-->
                        <input type="hidden" name="seasonal_migration_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'];?>">
                        <input type="hidden" name="when_migrated_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_when_migrated'];?>">
                        <input type="hidden" name="when_return_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_when_return'];?>">
                        <input type="hidden" name="where_migrated_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'];?>">
                        <input type="hidden" name="state_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_outside_state'];?>">
                        <input type="hidden" name="who_migrated_1" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_who_migrated'];?>">
                        <input type="hidden" name="survey_id" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id'];?>">
                        <input type="hidden" name="current_index" id="current_index" value="1">
                        <?php //EOC: Added hidden fields of household details so that we can save the children details by the postSurveyDetails API. By Akash Roshan On 08-November-2020 PM ID: 119819 ?>

                        <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Children Details <small class="display-block">Below 18 Years</small></h5>
                        <div class="row">
                            <div class="table-responsive col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <table id="household_table" class="table table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" class="text-center">Household Code<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">S.No. of Child<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Child Name<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Father's Name<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Mother's Name</th>
                                                <th rowspan="2" class="text-center">Status of Aadhaar<span class="text-danger">*</span></th>
                                                <!--<th rowspan="2" class="text-center">Aadhar Number<span class="text-danger">*</span></th>-->
                                                <th rowspan="2" class="text-center">Date of Birth<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Source of Verification of Date of Birth<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Age in completed years (As on 31/03/<?php if(isset($survey_year)){ echo $survey_year; }else{ echo "2021"; }?>)<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Gender<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Marital Status<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Does the child have a disability certificate?/ UDID card<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">If yes, which is the disability that is mentioned in the disability certificate<span class="text-danger">*</span></th>
												
												<!--Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 24-Nov-2020-->
												
                                                <th colspan="10" class="text-center">Child Functioning<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Is the child engaged in work ?<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Work Status (During last 30 days)<span class="text-danger">*</span></th>
												
                                                <th rowspan="2" class="text-center">Educational Status<span class="text-danger">*</span></th>
												
												<!--Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 24-Nov-2020-->
												
                                                <th rowspan="2" class="text-center">Currently Enrolled in Class<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Currently Enrolled in Institute<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Does the child travel outside the village/locality to school?<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Mode of transport to commute<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Distance of the school from the village/city (in km)<span class="text-danger">*</span></th>
												
                                                <th rowspan="2" class="text-center">Dropout Class<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Whether child is dropout or not attending school due to impact of COVID-19<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Reason if child is dropout or not attending school due to impact of COVID-19<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Child Status<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">First Reason for not being in School<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Second Reason for not being in School<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Strategy for Mainstreaming of OoSC<span class="text-danger">*</span></th>
                                                <th rowspan="2" class="text-center">Duration for Special Training Program<span class="text-danger">*</span></th>
                                            </tr>
                                            <tr>
                                                <th class="text-center">Seeing<span class="text-danger">*</span></th>
                                                <th class="text-center">Hearing<span class="text-danger">*</span></th>
                                                <th class="text-center">Walking<span class="text-danger">*</span></th>
                                                <th class="text-center">Fine Motor<span class="text-danger">*</span></th>
                                                <th class="text-center">Communication Understanding<span class="text-danger">*</span></th>
                                                <th class="text-center">Communication Being Understood<span class="text-danger">*</span></th>
                                                <th class="text-center">Concentrating<span class="text-danger">*</span></th>
                                                <th class="text-center">Accepting Change<span class="text-danger">*</span></th>
                                                <th class="text-center">Controlling Behaviour<span class="text-danger">*</span></th>
                                                <th class="text-center">Making Friends<span class="text-danger">*</span></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $edit = false;
                                            $check_in_edit_mode = true;//defind variable to handle if user has increase total oosc child by edit mode.
                                            for ($counter = (0+2);$counter < ($total_childrens+2); ) {
                                                if($check_in_edit_mode == true && count($children_details) > 0) {
                                                    $check_in_edit_mode = false;
                                                    $edit = true;
                                                    foreach($children_details as $children_detail) {
                                                        if(isset($show_only_for_this_child) && $show_only_for_this_child != $children_detail['OoscChildrenTempDetail']['ocd_id']){
                                                            //Nothing to do - added not to show the child which is not requested on enrolment page and monitoring page
                                                        }else{
                                                    ?>
                                                        <tr id="clone">
                                                            <td>
                                                                <input type="text" readonly class="form-control" name="household_code_<?php echo $counter;?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_household_code'];?>" />
                                                                <input type="hidden" name="id_<?php echo $counter;?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_id'];?>" />
                                                                <input type="hidden" name="child_survey_id_<?php echo $counter;?>" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id'];?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" readonly class="form-control" name="s_no_<?php echo $counter;?>" data-rule-digit="true" data-rule-requiredMin1Max50="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_sno'];?>" style="width:70px;" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="child_name_<?php echo $counter;?>" data-rule-requiredMin2Max60NoSpecialNoDigitSpaceAllowed="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_child_name'];?>" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="father_name_<?php echo $counter;?>" data-rule-requiredMin2Max60NoSpecialNoDigitSpaceAllowed="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_father_name'];?>" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="mother_name_<?php echo $counter;?>" data-rule-requiredMin2Max60NoSpecialNoDigitSpaceAllowed="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_mother_name'];?>" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <!--<select class="form-control select_tabular" onchange="aadhar_dependency(this)" name="aadhar_status_<?php echo $counter;?>"  data-rule-mandatory="true">-->
                                                                <select class="form-control select_tabular" name="aadhar_status_<?php echo $counter;?>"  data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_aadhar_status) && !empty($cc_aadhar_status)) {
                                                                        foreach ($cc_aadhar_status as $aadhar_status) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == $aadhar_status['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="'.$aadhar_status['OoscDropdownContent']['odrc_id'].'">'.$aadhar_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                            } else {
                                                                                echo '<option value="'.$aadhar_status['OoscDropdownContent']['odrc_id'].'">'.$aadhar_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <?php
                                                                $aadhar_number_disable = 'disabled';
                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == '159') {
                                                                    $aadhar_number_disable = '';
                                                                }
                                                                ?>
                                                                <input type="hidden" class="form-control" name="aadhar_number_<?php echo $counter;?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'];?>" style="width:200px;" data-rule-aadharNumber="true" <?php echo $aadhar_number_disable;?>/>
                                                            </td>
<!--                                                            <td>
                                                                <?php
                                                                //$aadhar_number_disable = 'disabled';
                                                                //if(isset($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == '159') {
                                                                //    $aadhar_number_disable = '';
                                                                //}
                                                                ?>
                                                                <input type="text" class="form-control" name="aadhar_number_<?php echo $counter;?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'];?>" style="width:200px;" data-rule-aadharNumber="true" <?php echo $aadhar_number_disable;?>/>
                                                            </td>-->
                                                            <td>
                                                                <input type="text" class="form-control pickadate-accessibility" name="dob_<?php echo $counter;?>" data-rule-mandatory="true" value="<?php echo date("d-M-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob']));?>" style="width:200px; cursor: pointer;" />
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="dob_verification_source_<?php echo $counter;?>" name="dob_verification_source_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_dob_verification_source) && !empty($cc_dob_verification_source)) {
                                                                        foreach ($cc_dob_verification_source as $dob_verification_source) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && ($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == '160' || $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == '161' || $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == '162')) {
                                                                                if($dob_verification_source['OoscDropdownContent']['odrc_id'] != '163'){
                                                                                    if (isset($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] == $dob_verification_source['OoscDropdownContent']['odrc_id']) {
                                                                                        echo '<option selected value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                                                                                    } else {
                                                                                        echo '<option value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                                                                                    }
                                                                                }
                                                                            }else{
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] == $dob_verification_source['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                                                                                } else {
                                                                                    echo '<option value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" id="age_<?php echo $counter;?>" name="age_<?php echo $counter;?>" data-rule-digit="true" data-rule-manadatory="true" value="<?php echo  $children_detail['OoscChildrenTempDetail']['ocd_age'];?>" style="width:100px;" readonly/>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" onchange="change_covid_reasons(this),setMainstreamingOptions(this)" name="child_gender_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <option value="1" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == '1') echo 'selected';?>>Male</option>
                                                                    <option value="2" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == '2') echo 'selected';?>>Female</option>
                                                                    <option value="3" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == '3') echo 'selected';?>>Transgender</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular marital-status-class" name="marital_status_<?php echo $counter;?>" id="marital_status_<?php echo $counter;?>" data-rule-mandatory="true"  <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_age']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_age']) && $children_detail['OoscChildrenTempDetail']['ocd_age'] <= 10){ echo "disabled"; }?> >
                                                                    <?php
                                                                    if (isset($cc_marital_status) && !empty($cc_marital_status)) {
                                                                        foreach ($cc_marital_status as $marital_status) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_marital_status']) && $children_detail['OoscChildrenTempDetail']['ocd_marital_status'] == $marital_status['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="'.$marital_status['OoscDropdownContent']['odrc_id'].'">'.$marital_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                            } else {
                                                                                echo '<option value="'.$marital_status['OoscDropdownContent']['odrc_id'].'">'.$marital_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $disability_dependency = 'disabled';
                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] == "2") {
                                                                    $disability_dependency = '';
                                                                }
                                                                ?>
                                                                <select class="form-control select_tabular" name="is_child_disabled_<?php echo $counter;?>" data-rule-mandatory="true" onchange="child_disablity_dependency(this)">
                                                                    <option value="">Select</option>
                                                                    <option value="1" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] == "1") echo 'selected'; ?>>No</option>
                                                                    <option value="2" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] == "2") echo 'selected'; ?>>Yes</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="disability_type_<?php echo $counter;?>" id="disability_type_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disability_dependency;?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_disability_type) && !empty($cc_disability_type)) {
                                                                        foreach ($cc_disability_type as $disability_type) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_disability_type']) && $children_detail['OoscChildrenTempDetail']['ocd_disability_type'] == $disability_type['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $disability_type['OoscDropdownContent']['odrc_id'] . '">' . $disability_type['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $disability_type['OoscDropdownContent']['odrc_id'] . '">' . $disability_type['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <!--Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 24-Nov-2020-->
                                                            <td>
                                                                <select class="form-control select_tabular" id="seeing_<?php echo $counter;?>" name="seeing_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_seeing_status']) && $children_detail['OoscChildrenTempDetail']['ocd_seeing_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="hearing_<?php echo $counter;?>" name="hearing_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_hearing_status']) && $children_detail['OoscChildrenTempDetail']['ocd_hearing_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="walking_<?php echo $counter;?>" name="walking_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_walking_status']) && $children_detail['OoscChildrenTempDetail']['ocd_walking_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="fine_motor_<?php echo $counter;?>" name="fine_motor_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status']) && $children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="communication_understanding_<?php echo $counter;?>" name="communication_understanding_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status']) && $children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="communication_being_understood_<?php echo $counter;?>" name="communication_being_understood_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status']) && $children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="concentrating_<?php echo $counter;?>" name="concentrating_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status']) && $children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="accepting_change_<?php echo $counter;?>" name="accepting_change_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status']) && $children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="controlling_behaviour_<?php echo $counter;?>" name="controlling_behaviour_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status']) && $children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="making_friends_<?php echo $counter;?>" name="making_friends_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <!--<option value="">Select</option>-->
                                                                    <?php
                                                                    if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                        foreach ($cc_difficulty as $difficulty) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status']) && $children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                //"Work Status (During last 30 days)" is dependent upon "Is the child engaged in work ?".
                                                                $child_enagage_disable = 'disabled';
                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '2') {
                                                                    $child_enagage_disable = '';
                                                                }
                                                                ?>
                                                                <select class="form-control select_tabular" name="is_engaged_dropdown_<?php echo $counter;?>"  data-rule-mandatory="true" onchange="child_enagage_disable(this)">
                                                                    <option value="">Select</option>
                                                                    <option value="1" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '1') echo 'selected';?>>No</option>
                                                                    <option value="2" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '2') echo 'selected';?>>Yes</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="work_status_<?php echo $counter;?>" name="work_status_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $child_enagage_disable;?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_engaged_work) && !empty($cc_engaged_work)) {
                                                                        foreach ($cc_engaged_work as $engaged_work) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days']) && $children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'] == $engaged_work['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $engaged_work['OoscDropdownContent']['odrc_id'] . '">' . $engaged_work['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $engaged_work['OoscDropdownContent']['odrc_id'] . '">' . $engaged_work['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="education_status_<?php echo $counter;?>" name="education_status_<?php echo $counter;?>" data-rule-mandatory="true" onchange="edu_state(this);">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_education_status) && !empty($cc_education_status)) {
                                                                        foreach ($cc_education_status as $education_status) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && $children_detail['OoscChildrenTempDetail']['ocd_education_status'] == $education_status['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $education_status['OoscDropdownContent']['odrc_id'] . '">' . $education_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $education_status['OoscDropdownContent']['odrc_id'] . '">' . $education_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            
                                                            <td>
                                                                <?php
                                                                $disabled = '';
                                                                ?>
                                                                <select class="form-control select_tabular" id="enrolled_class_<?php echo $counter;?>" name="enrolled_class_<?php echo $counter;?>" <?php echo $disabled;?>  data-rule-mandatory="true" onchange="enrolled_class_validation(<?php echo $counter;?>);">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_class) && !empty($cc_class)) {
                                                                        foreach ($cc_class as $class) {
//                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && in_array($children_detail['OoscChildrenTempDetail']['ocd_education_status'], array('47','48'))) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'] == $class['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
//                                                                            } else {
//                                                                                echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
//                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="enrolled_institute_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled;?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_education_institute) && !empty($cc_education_institute)) {
                                                                        foreach ($cc_education_institute as $education_institute) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'] == $education_institute['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $education_institute['OoscDropdownContent']['odrc_id'] . '">' . $education_institute['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $education_institute['OoscDropdownContent']['odrc_id'] . '">' . $education_institute['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                //If commuting outside is selected yes then only transportation and school distance fields will be enabled.
                                                                $commuting_outside_dependent_disable = 'disabled';
                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] == '2') {
                                                                    $commuting_outside_dependent_disable = '';
                                                                }
                                                                ?>
                                                                <select class="form-control select_tabular" name="is_commuting_outside_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <option value="1" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] == '1') echo 'selected'; ?>>No</option>
                                                                    <option value="2" <?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] == '2') echo 'selected'; ?>>Yes</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="transport_mode_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $commuting_outside_dependent_disable;?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_transport_mode) && !empty($cc_transport_mode)) {
                                                                        foreach ($cc_transport_mode as $transport_mode) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport']) && $children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'] == $transport_mode['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="'.$transport_mode['OoscDropdownContent']['odrc_id'].'">'.$transport_mode['OoscDropdownValue']['odv_value'].'</option>';
                                                                            } else {
                                                                                echo '<option value="'.$transport_mode['OoscDropdownContent']['odrc_id'].'">'.$transport_mode['OoscDropdownValue']['odv_value'].'</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="school_distance_<?php echo $counter;?>" value="<?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_school_distance']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_school_distance'])) echo $children_detail['OoscChildrenTempDetail']['ocd_school_distance'];?>" style="width:200px;"  data-rule-mandatory="true"  <?php echo $commuting_outside_dependent_disable;?>/>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="dropout_class_<?php echo $counter;?>" name="dropout_class_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled; ?>  onchange="dropout_class_validation(<?php echo $counter;?>);">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_class) && !empty($cc_class)) {
                                                                        foreach ($cc_class as $class) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) && $children_detail['OoscChildrenTempDetail']['ocd_dropout_class'] == $class['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $covid_status_dependent_disable = 'disabled';
                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && in_array($children_detail['OoscChildrenTempDetail']['ocd_covid_status'], array('355'))) {
                                                                    $covid_status_dependent_disable = '';
                                                                }
                                                                ?>
                                                                <select class="form-control select_tabular" name="covid_status_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_covid_status) && !empty($cc_covid_status)) {
                                                                        foreach ($cc_covid_status as $covid_status) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && $children_detail['OoscChildrenTempDetail']['ocd_covid_status'] == $covid_status['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="'.$covid_status['OoscDropdownContent']['odrc_id'].'">'.$covid_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                            } else {
                                                                                echo '<option value="'.$covid_status['OoscDropdownContent']['odrc_id'].'">'.$covid_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="covid_impact_reason_<?php echo $counter;?>" name="covid_impact_reason_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $covid_status_dependent_disable; ?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_covid_impact_reason) && !empty($cc_covid_impact_reason)) {
                                                                        foreach ($cc_covid_impact_reason as $covid_impact_reason) {
                                                                            if($covid_impact_reason['OoscDropdownContent']['odrc_id'] == '368'){
                                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && in_array($children_detail['OoscChildrenTempDetail']['ocd_gender'], array('2'))){
                                                                                    if (isset($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] == $covid_impact_reason['OoscDropdownContent']['odrc_id']) {
                                                                                        echo '<option selected value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                                    } else {
                                                                                        echo '<option value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                                    }
                                                                                }
                                                                            }else{
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] == $covid_impact_reason['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                                } else {
                                                                                    echo '<option value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular multiselectCheckbox" multiple="multiple" name="child_status_<?php echo $counter;?>[]" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
																	
                                                                    $ocdChildStatusArray = array();
                                                                    if(isset($children_detail['OoscChildrenTempDetail']['ocd_child_status'])){
                                                                            $ocdChildStatusArray = explode(',', $children_detail['OoscChildrenTempDetail']['ocd_child_status']);
                                                                    }
																	
                                                                    if (isset($cc_child_status) && !empty($cc_child_status)) {
                                                                        foreach ($cc_child_status as $child_status) {
                                                                            if (in_array($child_status['OoscDropdownContent']['odrc_id'], $ocdChildStatusArray)) {
                                                                                echo '<option selected value="' . $child_status['OoscDropdownContent']['odrc_id'] . '">' . $child_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $child_status['OoscDropdownContent']['odrc_id'] . '">' . $child_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="reason1_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled;?>>
                                                                    <?php
                                                                    if (isset($cc_reason) && !empty($cc_reason)) {
                                                                        foreach ($cc_reason as $reason) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_first_reason'] == $reason['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="reason2_<?php echo $counter;?>" <?php echo $disabled; ?>>
                                                                    <?php
                                                                    if (isset($cc_reason) && !empty($cc_reason)) {
                                                                        foreach ($cc_reason as $reason) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_second_reason'] == $reason['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            
                                                            <td>
                                                                <?php
                                                                $plan_enrolment_dependent_disable = 'disabled';
                                                                if(isset($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && in_array($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'], array('256', '261', '262', '371'))) {
                                                                    $plan_enrolment_dependent_disable = '';
                                                                }
                                                                ?>
                                                                <select class="form-control select_tabular" id="plan_enrolment_status_<?php echo $counter;?>" name="plan_enrolment_status_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                        <option value="">Select Enrolment Status</option>
                                                                        <?php
                                                                        if (isset($pi_enrol_plan) && !empty($pi_enrol_plan)) {
                                                                                foreach ($pi_enrol_plan as $enrol_plan) {
                                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] == $enrol_plan['OoscDropdownContent']['odrc_id']) {
                                                                                                echo '<option selected value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                        } else {
                                                                                                echo '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                        }
                                                                                }
                                                                        }
                                                                        ?>
                                                                </select>
                                                            </td>
                                                            
                                                            <td>
                                                                <select class="form-control select_tabular" id="plan_enrolment_duration_<?php echo $counter;?>" name="plan_enrolment_duration_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $plan_enrolment_dependent_disable;?>>
                                                                        <option value="">Select Duration</option>
                                                                        <?php
                                                                        if (isset($pi_enrol_plan_duration) && !empty($pi_enrol_plan_duration)) {
                                                                                foreach ($pi_enrol_plan_duration as $enrol_plan_duration) {
                                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] == $enrol_plan_duration['OoscDropdownContent']['odrc_id']) {
                                                                                                echo '<option selected value="' . $enrol_plan_duration['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                        } else {
                                                                                                echo '<option value="' . $enrol_plan_duration['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                        }
                                                                                }
                                                                        }
                                                                        ?>
                                                                </select>
                                                            </td>
                                                            
                                                        </tr>
                                                    <?php 
                                                        }
                                                        $counter++;
                                                    }
                                                } else {
                                                ?>
                                                    <tr id="clone_<?php echo $counter;?>">
                                                        <td>
                                                            <input type="text" readonly class="form-control" name="household_code_<?php echo $counter;?>" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_code'];?>" />
                                                            <input type="hidden" name="child_survey_id_<?php echo $counter;?>" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id'];?>" />
                                                        </td>
                                                        <td>
                                                            <input type="text" readonly class="form-control" name="s_no_<?php echo $counter;?>" data-rule-digit="true" data-rule-requiredMin1Max50="true" value="<?php echo $start_srno_of_child; ?>" style="width:70px;" />
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" name="child_name_<?php echo $counter;?>" data-rule-requiredMin2Max60NoSpecialNoDigitSpaceAllowed="true" value="" style="width:200px;" />
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" name="father_name_<?php echo $counter;?>" data-rule-requiredMin2Max60NoSpecialNoDigitSpaceAllowed="true" value="" style="width:200px;" />
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" name="mother_name_<?php echo $counter;?>" data-rule-requiredMin2Max60NoSpecialNoDigitSpaceAllowed="true" value="" style="width:200px;" />
                                                        </td>
                                                        <td>
                                                            <!--<select class="form-control select_tabular"  onchange="aadhar_dependency(this)" name="aadhar_status_<?php echo $counter;?>" data-rule-mandatory="true">-->
                                                            <select class="form-control select_tabular" name="aadhar_status_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_aadhar_status) && !empty($cc_aadhar_status)) {
                                                                    foreach ($cc_aadhar_status as $aadhar_status) {
                                                                        echo '<option value="'.$aadhar_status['OoscDropdownContent']['odrc_id'].'">'.$aadhar_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <?php $aadhar_number_disable = 'disabled'; ?>
                                                            <input type="hidden" class="form-control" name="aadhar_number_<?php echo $counter;?>" value="" style="width:200px;" data-rule-aadharNumber="true" <?php echo $aadhar_number_disable;?>/>
                                                        </td>
<!--                                                        <td>
                                                            <?php
                                                            //$aadhar_number_disable = 'disabled';
                                                            ?>
                                                            <input type="text" class="form-control" name="aadhar_number_<?php echo $counter;?>" value="" style="width:200px;" data-rule-aadharNumber="true" <?php echo $aadhar_number_disable;?>/>
                                                        </td>-->
                                                        <td>
                                                            <input type="text" class="form-control pickadate-accessibility" name="dob_<?php echo $counter;?>" data-rule-mandatory="true" value="" style="width:200px;" />
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="dob_verification_source_<?php echo $counter;?>" name="dob_verification_source_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_dob_verification_source) && !empty($cc_dob_verification_source)) {
                                                                    foreach ($cc_dob_verification_source as $dob_verification_source) {
                                                                        echo '<option value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" id="age_<?php echo $counter;?>" name="age_<?php echo $counter;?>" data-rule-digit="true" data-rule-manadatory="true" value="" style="width:100px;" readonly/>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" onchange="change_covid_reasons(this),setMainstreamingOptions(this)" name="child_gender_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <option value="">Select</option>
                                                                <option value="1">Male</option>
                                                                <option value="2">Female</option>
                                                                <option value="3">Transgender</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular marital-status-class" name="marital_status_<?php echo $counter;?>" id="marital_status_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <?php
                                                                if (isset($cc_marital_status) && !empty($cc_marital_status)) {
                                                                    foreach ($cc_marital_status as $marital_status) {
                                                                        echo '<option value="'.$marital_status['OoscDropdownContent']['odrc_id'].'">'.$marital_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $disability_dependency = 'disabled';
                                                            ?>
                                                            <select class="form-control select_tabular" name="is_child_disabled_<?php echo $counter;?>" data-rule-mandatory="true" onchange="child_disablity_dependency(this)">
                                                                <option value="">Select</option>
                                                                <option value="1">No</option>
                                                                <option value="2">Yes</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" name="disability_type_<?php echo $counter;?>" id="disability_type_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disability_dependency;?>>
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_disability_type) && !empty($cc_disability_type)) {
                                                                    foreach ($cc_disability_type as $disability_type) {
                                                                        echo '<option value="' . $disability_type['OoscDropdownContent']['odrc_id'] . '">' . $disability_type['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
														<!--Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 24-Nov-2020-->
                                                        <td>
                                                            <select class="form-control select_tabular" id="seeing_<?php echo $counter;?>" name="seeing_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="hearing_<?php echo $counter;?>" name="hearing_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="walking_<?php echo $counter;?>" name="walking_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="fine_motor_<?php echo $counter;?>" name="fine_motor_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="communication_understanding_<?php echo $counter;?>" name="communication_understanding_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="communication_being_understood_<?php echo $counter;?>" name="communication_being_understood_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="concentrating_<?php echo $counter;?>" name="concentrating_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="accepting_change_<?php echo $counter;?>" name="accepting_change_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="controlling_behaviour_<?php echo $counter;?>" name="controlling_behaviour_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="making_friends_<?php echo $counter;?>" name="making_friends_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                <!--<option value="">Select</option>-->
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            //"Work Status (During last 30 days)" is dependent upon "Is the child engaged in work ?".
                                                            $child_enagage_disable = 'disabled';
                                                            ?>
                                                            <select class="form-control select_tabular" name="is_engaged_dropdown_<?php echo $counter;?>"  data-rule-mandatory="true" onchange="child_enagage_disable(this)">
                                                                <option value="">Select</option>
                                                                <option value="1">No</option>
                                                                <option value="2">Yes</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="work_status_<?php echo $counter;?>" name="work_status_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $child_enagage_disable;?>>
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_engaged_work) && !empty($cc_engaged_work)) {
                                                                    foreach ($cc_engaged_work as $engaged_work) {
                                                                        echo '<option value="' . $engaged_work['OoscDropdownContent']['odrc_id'] . '">' . $engaged_work['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="education_status_<?php echo $counter;?>" name="education_status_<?php echo $counter;?>" data-rule-mandatory="true" onchange="edu_state(this);">
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_education_status) && !empty($cc_education_status)) {
                                                                    foreach ($cc_education_status as $education_status) {
                                                                        echo '<option value="' . $education_status['OoscDropdownContent']['odrc_id'] . '">' . $education_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $disabled = 'disabled';
                                                            ?>
                                                            <select class="form-control select_tabular" id="enrolled_class_<?php echo $counter;?>" name="enrolled_class_<?php echo $counter;?>" <?php echo $disabled;?>  data-rule-mandatory="true" onchange="enrolled_class_validation(<?php echo $counter;?>);">
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_class) && !empty($cc_class)) {
                                                                    foreach ($cc_class as $class) {
                                                                        echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" name="enrolled_institute_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled;?>>
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_education_institute) && !empty($cc_education_institute)) {
                                                                    foreach ($cc_education_institute as $education_institute) {
                                                                        echo '<option value="' . $education_institute['OoscDropdownContent']['odrc_id'] . '">' . $education_institute['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            //If commuting outside is selected yes then only transportation and school distance fields will be enabled.
                                                            $commuting_outside_dependent_disable = 'disabled';
                                                            ?>
                                                            <select class="form-control select_tabular" name="is_commuting_outside_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled;?>>
                                                                <option value="">Select</option>
                                                                <option value="1">No</option>
                                                                <option value="2">Yes</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" name="transport_mode_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $commuting_outside_dependent_disable;?>>
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_transport_mode) && !empty($cc_transport_mode)) {
                                                                    foreach ($cc_transport_mode as $transport_mode) {
                                                                        echo '<option value="'.$transport_mode['OoscDropdownContent']['odrc_id'].'">'.$transport_mode['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" name="school_distance_<?php echo $counter;?>" value="" style="width:200px;"  data-rule-mandatory="true" <?php echo $commuting_outside_dependent_disable;?>/>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="dropout_class_<?php echo $counter;?>" name="dropout_class_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled; ?>  onchange="dropout_class_validation(<?php echo $counter;?>);">
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_class) && !empty($cc_class)) {
                                                                    foreach ($cc_class as $class) {
                                                                        echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" name="covid_status_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_covid_status) && !empty($cc_covid_status)) {
                                                                    foreach ($cc_covid_status as $covid_status) {
                                                                        echo '<option value="'.$covid_status['OoscDropdownContent']['odrc_id'].'">'.$covid_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" id="covid_impact_reason_<?php echo $counter;?>" name="covid_impact_reason_<?php echo $counter;?>" data-rule-mandatory="true" disabled>
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_covid_impact_reason) && !empty($cc_covid_impact_reason)) {
                                                                    foreach ($cc_covid_impact_reason as $covid_impact_reason) {
                                                                        echo '<option value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular multiselectCheckbox" multiple="multiple" name="child_status_<?php echo $counter;?>[]" data-rule-mandatory="true">
                                                                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_child_status) && !empty($cc_child_status)) {
                                                                    foreach ($cc_child_status as $child_status) {
                                                                        echo '<option value="' . $child_status['OoscDropdownContent']['odrc_id'] . '">' . $child_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" name="reason1_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $disabled;?>>
                                                                <?php
                                                                if (isset($cc_reason) && !empty($cc_reason)) {
                                                                    foreach ($cc_reason as $reason) {
                                                                        echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-control select_tabular" name="reason2_<?php echo $counter;?>" <?php echo $disabled; ?>>
                                                                <?php
                                                                if (isset($cc_reason) && !empty($cc_reason)) {
                                                                    foreach ($cc_reason as $reason) {
                                                                        echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        
                                                        <td>
                                                            <select class="form-control select_tabular" id="plan_enrolment_status_<?php echo $counter;?>" name="plan_enrolment_status_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                    <option value="">Select Enrolment Status</option>
                                                                    <?php
                                                                    if (isset($pi_enrol_plan) && !empty($pi_enrol_plan)) {
                                                                            foreach ($pi_enrol_plan as $enrol_plan) {
                                                                                    echo '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                    }
                                                                    ?>
                                                            </select>
                                                        </td>
                                                        
                                                        <td>
                                                            <select class="form-control select_tabular" id="plan_enrolment_duration_<?php echo $counter;?>" name="plan_enrolment_duration_<?php echo $counter;?>" data-rule-mandatory="true" disabled>
                                                                    <option value="">Select Duration</option>
                                                                    <?php
                                                                    if (isset($pi_enrol_plan_duration) && !empty($pi_enrol_plan_duration)) {
                                                                            foreach ($pi_enrol_plan_duration as $enrol_plan_duration) {
                                                                                    echo '<option value="' . $enrol_plan_duration['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan_duration['OoscDropdownValue']['odv_value'] . '</option>';       
                                                                            }
                                                                    }
                                                                    ?>
                                                            </select>
                                                        </td>
                                                        
                                                    </tr>
                                                <?php 
                                                    $counter++;
                                                    $start_srno_of_child++;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 mt-20 mb-20 text-center">
                                <?php 
                                echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'childrenList'), array('class' => 'btn btn-default mr-10'));
                                ?>
                                <?php
                                //BOC: Added css to show to only show the details for the review purpose and not provide the edit functionality. By Akash Roshan On 28-November-2020 PM ID: 119820
                                if(!isset($is_show_children_page) || $is_show_children_page != true) {
                                ?>
                                    <input type="button" class="btn btn-success" name="submit" id="submit" value="Save and Finish"  onclick="saveChildrenInformation()" />
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </form>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>
<script>
    
    var survey_year = $("#survey_year").val();
    var twenty_minus = survey_year - 20;
    
    // Accessibility labels
    if ($('.pickadate-accessibility').length > 0) {
        $('.pickadate-accessibility').pickadate({
            labelMonthNext: 'Go to the next month',
            labelMonthPrev: 'Go to the previous month',
            labelMonthSelect: 'Pick a month from the dropdown',
            labelYearSelect: 'Pick a year from the dropdown',
            selectMonths: true,
            selectYears: true,
            format: "dd-mmm-yyyy",
            min: [twenty_minus,1,01],//min 01-feb SURVEYYEAR
            max: [survey_year,2,31] //max 31-march SURVEYYEAR-20
        });
    }
    
    //BOC: Calcualting Age till 31-Mar-2020 and showing in the Age field. By Akash Roshan On 11-November-2020 PM ID: 119819
    $(document).on('change', 'input[name^=dob_]', function () {
        
        var selection = $(this).val();
        var field_name = $(this).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        //reset the gender field on changing DOB
        $('select[name^=child_gender_' + index + ']').select2('val', '0');
        
        if(selection != ''){
            var dob = new Date(selection);
            var till_date = survey_year+'-03-31';
            var today = new Date(till_date);
            
            var dayDiff = Math.ceil(today.getTime() - dob.getTime()) / (1000 * 60 * 60 * 24 * 365);
            var age = parseInt(dayDiff);
            if(age >= '23' || age <= '2'){
                swal('allowed age: 03-22+');
                $('input[name=dob_'+index+']').val('');
                $('input[name=age_'+index+']').val('');
            }else{
                $('input[name=age_'+index+']').val(age);

                //BOC: Made changes by Arihant Jain on 10-December-2020 to select the marital status option on basis of age
                if(age <= 10){
                        $('#marital_status_'+index).attr('disabled', 'disabled');
                        $("#marital_status_"+index+" option").filter(function() {
                                return this.text == '1-Never Married'; 
                        }).attr('selected', true);
                        $('#marital_status_'+index).select2().val('1-Never Married');
                }else{
                        $('#marital_status_'+index).removeAttr("disabled");
                        $('#marital_status_'+index+' option').filter(function() {
                                return ($(this).text() == '1-Never Married');
                        }).prop('selected', true);
                        $('#marital_status_'+index).select2().val('1-Never Married');
                }
                //EOC: Made changes by Arihant Jain on 10-December-2020 to select the marital status option on basis of age
            }
        }
    });
    //EOC: Calcualting Age till 31-Mar-2020 and showing in the Age field. By Akash Roshan On 11-November-2020 PM ID: 119819
    
    //BOC: Code added to change the strategy of mainstreaming child options on change of DOB and Gender
    function setMainstreamingOptions(data) {
        //get the gender
        var gender_selection = $(data).val();
        var field_name = $(data).attr('name');
        //get child index
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        //get dob for current indexed child
        var dob_input = $('input[name=dob_' + index + ']');
        var dob_selection = $(dob_input).val();
        var dob = new Date(dob_selection);
        var till_date = survey_year+'-03-31';
        var today = new Date(till_date);
        //calculate age from dob
        var dayDiff = Math.ceil(today.getTime() - dob.getTime()) / (1000 * 60 * 60 * 24 * 365);
        var age = parseInt(dayDiff);
        //get mainstreaming options only when both DOB and Gender are selected
        if(gender_selection != '' && dob_selection != ''){
            //BOC: to update the enrolment status dropdown (Arihant Jain on 24-Dec-2020)
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'getEnrolmentOptions')); ?>",
                data: 'age=' + age + '&gender=' + gender_selection,
                complete: function () {
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                },
                success: function (data) {
                    if (data != '') {
                        data = $.parseJSON(data);
                        $("#plan_enrolment_status_"+index).html(data.enrolmentOptions);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                }
            });
            //EOC: to update the enrolment status dropdown (Arihant Jain on 24-Dec-2020)
        }
    }
    //EOC: Code added to change the strategy of mainstreaming child options on change of DOB and Gender
    
    function saveChildrenInformation() {
        $(".validation-error-label").remove();
        if ($("#form_household").valid()) {
            
            var total_boys = parseInt($('input[name=total_male_1]').val());
            var total_girls = parseInt($('input[name=total_female_1]').val());
            var total_transgenders = parseInt($('input[name=total_transgender_1]').val());
            
            //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
            var total_children_3_5_years = parseInt($('input[name=3_5_years_1]').val());
            var total_children_6_10_years = parseInt($('input[name=6_10_years_1]').val());
            var total_children_11_13_years = parseInt($('input[name=11_13_years_1]').val());
            var total_children_14_15_years = parseInt($('input[name=14_15_years_1]').val());
            var total_children_16_17_years = parseInt($('input[name=16_17_years_1]').val());
            var total_children_18_plus_years = parseInt($('input[name=18_plus_years_1]').val());
            
            var total_boys_selected = 0;
            var total_girls_selected = 0;
            var total_transgenders_selected = 0;
            
            //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
            var total_children_3_5_years_selected = 0;
            var total_children_6_10_years_selected = 0;
            var total_children_11_13_years_selected = 0;
            var total_children_14_15_years_selected = 0;
            var total_children_16_17_years_selected = 0;
            var total_children_18_plus_years_selected = 0;
            
            
            $("select[name^=child_gender_]").each(function(){
                    var field_name = $(this).attr('name');
                    var pos = field_name.lastIndexOf('_');
                    var index = field_name.substring(pos+1);
                    var selected_gender_option = $("select[name^=child_gender_"+index+"] option:selected").text();
                    if(selected_gender_option == 'Male' || selected_gender_option == 'male'){
                        total_boys_selected += 1;
                    }else if(selected_gender_option == 'Female' || selected_gender_option == 'female'){
                        total_girls_selected += 1;
                    }else{
                        total_transgenders_selected += 1;
                    }
                    
                    //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                    if($('input[name=age_'+index+']').val() == '3' || $('input[name=age_'+index+']').val() == '4' || $('input[name=age_'+index+']').val() == '5'){
                            total_children_3_5_years_selected += 1;
                    }else if($('input[name=age_'+index+']').val() == '6' || $('input[name=age_'+index+']').val() == '7' || $('input[name=age_'+index+']').val() == '8' || $('input[name=age_'+index+']').val() == '9' || $('input[name=age_'+index+']').val() == '10'){
                            total_children_6_10_years_selected += 1;
                    }else if($('input[name=age_'+index+']').val() == '11' || $('input[name=age_'+index+']').val() == '12' || $('input[name=age_'+index+']').val() == '13'){
                            total_children_11_13_years_selected += 1;
                    }else if($('input[name=age_'+index+']').val() == '14' || $('input[name=age_'+index+']').val() == '15'){
                            total_children_14_15_years_selected += 1;
                    }else if($('input[name=age_'+index+']').val() == '16' || $('input[name=age_'+index+']').val() == '17'){
                            total_children_16_17_years_selected += 1;
                    }else if($('input[name=age_'+index+']').val() >= '18'){
                            total_children_18_plus_years_selected += 1;
                    }
            });
            
            if(total_boys < total_boys_selected || total_girls < total_girls_selected || total_transgenders < total_transgenders_selected){
                    swal("Error!", "Number of Male OR Female OR Transgender selected here is more than Number of Boys OR Girls OR Transgenders entered in Household page (Total Boys: "+total_boys+", Total Girls: "+total_girls+", Total Transgenders: "+total_transgenders+").", "error", {
                      button: "Ok",
                    });
                    return false;
            }
            
            //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
            if(total_children_3_5_years != total_children_3_5_years_selected || total_children_6_10_years != total_children_6_10_years_selected || total_children_11_13_years != total_children_11_13_years_selected || total_children_14_15_years != total_children_14_15_years_selected || total_children_16_17_years != total_children_16_17_years_selected || total_children_18_plus_years != total_children_18_plus_years_selected){
                    swal("Error!", "Age group wise number of children on children page and household page (3-5 years: "+total_children_3_5_years+", 6-10 years: "+total_children_6_10_years+", 11-13 years: "+total_children_11_13_years+", 14-15 years: "+total_children_14_15_years+", 16-17 years: "+total_children_16_17_years+", 18+ years: "+total_children_18_plus_years+") mismatched.", "error", {
                      button: "Ok",
                    });
                    return false;
            }
	    
            $('.marital-status-class').removeAttr("disabled");
            
            var datastring = $("#form_household").serialize();
            
            var current_index = 1;
            
            //Show loader and its overlay
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addHousehold')); ?>",
                data: datastring + '&current_index='+current_index,
                complete: function () {
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                },
                success: function (data) {
                    if (data != '') {
                        data = $.parseJSON(data);
                        if (data.response.status == 'failure') {
                            $("#child_top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>�</span><span class="sr-only">Close</span></button>'+data.response.message+'</div>');
                            setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
                        } else if (data.response.status == 'success') {
                            <?php if (!$edit) { ?>
                                
                            <?php } else { ?>
                                
                            <?php } ?>
                            location.href = "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'householdList')); ?>";
                        }
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {

                }
            });
        }else{
            var error_message = "Following fields have invalid data:<br>";
            var field_name = "";
            var corrected_field_name = "";
            var index = "";
            var child_serial_number = "";
            $(".form-control.error").each(function() {
                //getting the 'name' attribute
                field_name = ($(this).attr('name'));
                //get 'S.No. of OOSC' field value of current child
                child_serial_number = $(this).closest('[id^=clone]').find('input[name^=s_no_]');
                child_serial_number = child_serial_number.val();
                //getting last occurence of underscore
                index = field_name.lastIndexOf("_");
                //truncating string from last underscore and afterwards
                field_name = field_name.slice(0, index);
                //replacing rest of the underscores with space
                field_name = field_name.replace(/\_/g, ' ');
                //capitalize first letter of each word
                field_name = field_name.replace(/\w\S*/g, function(txt){return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();})
                //making a new-line string of field names
                corrected_field_name += '"'+field_name+'" for Child S.No. '+child_serial_number+'<br>';
            });
            $("#outer_top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+error_message+corrected_field_name+'</div>');
            setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
        }
    }
    function edu_state(data){
        var selection = $(data).val();
        var field_name = $(data).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        
        /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
        //3-Currently Enrolled in school and attending  regularly
        //2-Currently Enrolled in pre-primary classes
        //1-Currently Enrolled in AWC
        if(selection == '348' || selection == '347' || selection == '346'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');
            $('select[name=covid_status_'+index+']').val("");
            $('select[name=covid_status_'+index+']').trigger('change');
            
            $('select[name=reason1_'+index+']').attr('disabled','disabled');
            $('select[name=reason1_'+index+']').val('57');
            $('select[name=reason1_'+index+']').trigger('change');
            
            $('select[name=reason2_'+index+']').attr('disabled','disabled');
            $('select[name=reason2_'+index+']').val('57');
            $('select[name=reason2_'+index+']').trigger('change');
            
            $('select[name=plan_enrolment_status_'+index+']').attr('disabled','disabled');
            $('select[name=plan_enrolment_status_'+index+']').val("");
            $('select[name=plan_enrolment_status_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //4-Currently Enrolled in school but has not attended school continuously during last one month (30 days)
        else if(selection == '349'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //5-Currently Enrolled in school and not attending  regularly
        else if(selection == '350'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
        //    $('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
        //    $('select[name=plan_enrolment_duration_'+index+']').val("");
        //    $('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //6-Currently Enrolled in school but never attended school
        else if(selection == '351'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //7-Dropped out from school during last academic school year or before
        else if(selection == '352'){
            $('select[name=dropout_class_'+index+']').removeAttr('disabled');//dropout class
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_class_'+index+']').val("");
            $('select[name=enrolled_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val("");
            $('select[name=enrolled_institute_'+index+']').trigger('change');
            
            $('select[name=is_commuting_outside_'+index+']').attr('disabled','disabled');
            $('select[name=is_commuting_outside_'+index+']').val("");
            $('select[name=is_commuting_outside_'+index+']').trigger('change');
            
            $('select[name=transport_mode_'+index+']').attr('disabled','disabled');
            $('select[name=transport_mode_'+index+']').val("");
            $('select[name=transport_mode_'+index+']').trigger('change');
            
            $('input[name=school_distance_'+index+']').attr('disabled','disabled');
            $('input[name=school_distance_'+index+']').val("");
            
        //    $('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
        //    $('select[name=plan_enrolment_duration_'+index+']').val("");
        //    $('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //8-Never enrolled
        //372 - for Repeater as asked by J&K Team in task (125219)
        else if(selection == '353' || selection == '372'){
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_class_'+index+']').val("");
            $('select[name=enrolled_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val("");
            $('select[name=enrolled_institute_'+index+']').trigger('change');
            
            $('select[name=is_commuting_outside_'+index+']').attr('disabled','disabled');
            $('select[name=is_commuting_outside_'+index+']').val("");
            $('select[name=is_commuting_outside_'+index+']').trigger('change');
            
            $('select[name=transport_mode_'+index+']').attr('disabled','disabled');
            $('select[name=transport_mode_'+index+']').val("");
            $('select[name=transport_mode_'+index+']').trigger('change');
            
            $('input[name=school_distance_'+index+']').attr('disabled','disabled');
            $('input[name=school_distance_'+index+']').val("");
            
        //    $('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
        //    $('select[name=plan_enrolment_duration_'+index+']').val("");
        //    $('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //1-Currently Enrolled in AWC
        //2-Currently Enrolled in pre-primary classes
        else{
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_class_'+index+']').val("");
            $('select[name=enrolled_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val("");
            $('select[name=enrolled_institute_'+index+']').trigger('change');
            
            $('select[name=is_commuting_outside_'+index+']').attr('disabled','disabled');
            $('select[name=is_commuting_outside_'+index+']').val("");
            $('select[name=is_commuting_outside_'+index+']').trigger('change');
            
            $('select[name=transport_mode_'+index+']').attr('disabled','disabled');
            $('select[name=transport_mode_'+index+']').val("");
            $('select[name=transport_mode_'+index+']').trigger('change');
            
            $('input[name=school_distance_'+index+']').attr('disabled','disabled');
            $('input[name=school_distance_'+index+']').val("");
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');
            $('select[name=covid_status_'+index+']').val("");
            $('select[name=covid_status_'+index+']').trigger('change');
            
            $('select[name=reason1_'+index+']').attr('disabled','disabled');
            $('select[name=reason1_'+index+']').val('57');
            $('select[name=reason1_'+index+']').trigger('change');
            
            $('select[name=reason2_'+index+']').attr('disabled','disabled');
            $('select[name=reason2_'+index+']').val('57');
            $('select[name=reason2_'+index+']').trigger('change');
            
            $('select[name=plan_enrolment_status_'+index+']').attr('disabled','disabled');
            $('select[name=plan_enrolment_status_'+index+']').val("");
            $('select[name=plan_enrolment_status_'+index+']').trigger('change');
            
        //    $('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
        //    $('select[name=plan_enrolment_duration_'+index+']').val("");
        //    $('select[name=plan_enrolment_duration_'+index+']').trigger('change');
            
        }
        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
    }
	
    /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
    <?php //BOC: Made changes to set the dependent fields according to the education status. By Akash Roshan On 11-November-2020 PM ID: 119819?>
    $("select[name^=education_status_]").each(function(){
        var selection = $(this).val();
        var field_name = $(this).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        
        /*if(selection == '47'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');//dropout class due to covid
            $('select[name=reason1_'+index+']').attr('disabled','disabled');
            $('select[name=reason1_'+index+']').val('57');
            $('select[name=reason2_'+index+']').attr('disabled','disabled');
            $('select[name=reason2_'+index+']').val('57');
        }
        else if(selection == '48'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class   
        }
        else if(selection == '49'){
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('input[name=enrolled_class_'+index+']').val('');
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val('');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=dropout_class_'+index+']').removeAttr('disabled');//dropout class
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
        }
        else if(selection == '50'){
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('input[name=enrolled_class_'+index+']').val('');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val('');
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');//dropout/not attending class due to covid
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
        }
        else{
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('input[name=enrolled_class_'+index+']').val('');
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val('');
            $('select[name=reason1_'+index+']').attr('disabled','disabled');
            $('select[name=reason1_'+index+']').val('57');
            $('select[name=reason2_'+index+']').attr('disabled','disabled');
            $('select[name=reason2_'+index+']').val('57');
            $('input[name=enrolled_class1_'+index+']').attr('disabled','disabled');
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');//dropout/not attending class due to covid
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
        }*/
        
        /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
        //3-Currently Enrolled in school and attending  regularly
        //2-Currently Enrolled in pre-primary classes
        //1-Currently Enrolled in AWC
        if(selection == '348' || selection == '347' || selection == '346'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');
            $('select[name=covid_status_'+index+']').val("");
            $('select[name=covid_status_'+index+']').trigger('change');
            
            $('select[name=reason1_'+index+']').attr('disabled','disabled');
            $('select[name=reason1_'+index+']').val('57');
            $('select[name=reason1_'+index+']').trigger('change');
            
            $('select[name=reason2_'+index+']').attr('disabled','disabled');
            $('select[name=reason2_'+index+']').val('57');
            $('select[name=reason2_'+index+']').trigger('change');
            
            $('select[name=plan_enrolment_status_'+index+']').attr('disabled','disabled');
            $('select[name=plan_enrolment_status_'+index+']').val("");
            $('select[name=plan_enrolment_status_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //4-Currently Enrolled in school but has not attended school continuously during last one month (30 days)
        else if(selection == '349'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //5-Currently Enrolled in school and not attending  regularly
        else if(selection == '350'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //6-Currently Enrolled in school but never attended school
        else if(selection == '351'){
            $('select[name=enrolled_class_'+index+']').removeAttr('disabled');
            $('select[name=enrolled_institute_'+index+']').removeAttr('disabled');
            $('select[name=is_commuting_outside_'+index+']').removeAttr('disabled');
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //7-Dropped out from school during last academic school year or before
        else if(selection == '352'){
            $('select[name=dropout_class_'+index+']').removeAttr('disabled');//dropout class
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_class_'+index+']').val("");
            $('select[name=enrolled_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val("");
            $('select[name=enrolled_institute_'+index+']').trigger('change');
            
            $('select[name=is_commuting_outside_'+index+']').attr('disabled','disabled');
            $('select[name=is_commuting_outside_'+index+']').val("");
            $('select[name=is_commuting_outside_'+index+']').trigger('change');
            
            $('select[name=transport_mode_'+index+']').attr('disabled','disabled');
            $('select[name=transport_mode_'+index+']').val("");
            $('select[name=transport_mode_'+index+']').trigger('change');
            
            $('input[name=school_distance_'+index+']').attr('disabled','disabled');
            $('input[name=school_distance_'+index+']').val("");
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //8-Never enrolled
        //372 - for Repeater as asked by J&K Team in task (125219)
        else if(selection == '353' || selection == '372'){
            $('select[name=reason1_'+index+']').removeAttr('disabled');
            $('select[name=reason2_'+index+']').removeAttr('disabled');
            $('select[name=covid_status_'+index+']').removeAttr('disabled');//dropout/not attending class due to covid
            $('select[name=plan_enrolment_status_'+index+']').removeAttr('disabled');
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_class_'+index+']').val("");
            $('select[name=enrolled_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val("");
            $('select[name=enrolled_institute_'+index+']').trigger('change');
            
            $('select[name=is_commuting_outside_'+index+']').attr('disabled','disabled');
            $('select[name=is_commuting_outside_'+index+']').val("");
            $('select[name=is_commuting_outside_'+index+']').trigger('change');
            
            $('select[name=transport_mode_'+index+']').attr('disabled','disabled');
            $('select[name=transport_mode_'+index+']').val("");
            $('select[name=transport_mode_'+index+']').trigger('change');
            
            $('input[name=school_distance_'+index+']').attr('disabled','disabled');
            $('input[name=school_distance_'+index+']').val("");
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        //1-Currently Enrolled in AWC
        //2-Currently Enrolled in pre-primary classes
        else{
            $('select[name=enrolled_class_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_class_'+index+']').val("");
            $('select[name=enrolled_class_'+index+']').trigger('change');
            
            $('select[name=enrolled_institute_'+index+']').attr('disabled','disabled');
            $('select[name=enrolled_institute_'+index+']').val("");
            $('select[name=enrolled_institute_'+index+']').trigger('change');
            
            $('select[name=is_commuting_outside_'+index+']').attr('disabled','disabled');
            $('select[name=is_commuting_outside_'+index+']').val("");
            $('select[name=is_commuting_outside_'+index+']').trigger('change');
            
            $('select[name=transport_mode_'+index+']').attr('disabled','disabled');
            $('select[name=transport_mode_'+index+']').val("");
            $('select[name=transport_mode_'+index+']').trigger('change');
            
            $('input[name=school_distance_'+index+']').attr('disabled','disabled');
            $('input[name=school_distance_'+index+']').val("");
            
            $('select[name=dropout_class_'+index+']').attr('disabled','disabled');//dropout class
            $('select[name=dropout_class_'+index+']').val("0");
            $('select[name=dropout_class_'+index+']').trigger('change');
            
            $('select[name=covid_status_'+index+']').attr('disabled','disabled');
            $('select[name=covid_status_'+index+']').val("");
            $('select[name=covid_status_'+index+']').trigger('change');
            
            $('select[name=reason1_'+index+']').attr('disabled','disabled');
            $('select[name=reason1_'+index+']').val('57');
            $('select[name=reason1_'+index+']').trigger('change');
            
            $('select[name=reason2_'+index+']').attr('disabled','disabled');
            $('select[name=reason2_'+index+']').val('57');
            $('select[name=reason2_'+index+']').trigger('change');
            
            $('select[name=plan_enrolment_status_'+index+']').attr('disabled','disabled');
            $('select[name=plan_enrolment_status_'+index+']').val("");
            $('select[name=plan_enrolment_status_'+index+']').trigger('change');
            
            //$('select[name=plan_enrolment_duration_'+index+']').attr('disabled','disabled');
            //$('select[name=plan_enrolment_duration_'+index+']').val("");
            //$('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/        
    });
    <?php //EOC: Made changes to set the dependent fields according to the education status. By Akash Roshan On 11-November-2020 PM ID: 119819?>
    
    //Function to enable/diable the aadhar no. fields
    function aadhar_dependency(data) {
        var selection = $(data).val();
        var field_name = $(data).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection == '159'){
            $('input[name=aadhar_number_'+index+']').prop("disabled", false);
        } else {
            $('input[name=aadhar_number_'+index+']').prop("disabled", true);
        }
        
        //BOC: to update the source of verification of date of birth dropdown (Arihant Jain on 06-Jan-2021)
        $(".loader-overlay").show();
        $(".loader").show();
        $.ajax({
            type: "POST",
            url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'getSourceDobOptions')); ?>",
            data: 'selected_adhar_option='+selection,
            complete: function () {
                $(".loader-overlay").hide();
                $(".loader").hide();
            },
            success: function (data) {
                if (data != '') {
                    data = $.parseJSON(data);
                    $("#dob_verification_source_"+index).html(data.sourceDobOptions);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
            }
        });
        //BOC: to update the source of verification of date of birth dropdown (Arihant Jain on 06-Jan-2021)
        
    }
    //Function to enable/diable dependent input fields of child-disable.
    function child_disablity_dependency(data) {
        var selection = $(data).val();
        var field_name = $(data).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection == '2'){
            $('#disability_type_'+index).prop("disabled", false);
        } else {
            $('#disability_type_'+index).prop("disabled", true);
        }
    }
    //Function to enable/diable dependent input fields of child-engage-in-work.
    function child_enagage_disable(data) {
        var selection = $(data).val();
        var field_name = $(data).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection == '2'){
            $('#work_status_'+index).prop("disabled", false);
        } else {
            $('#work_status_'+index).prop("disabled", true);
        }
    }
    
    //BOC: If commuting outside is selected yes then only transportation and school distance fields will be enabled. By Akash Roshan On 11-November-2020 PM ID: 119819
    $(document).on('change', 'select[name^=is_commuting_outside_]', function () {
        var selection = $(this).val();
        var field_name = $(this).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection == '2'){
            $('select[name=transport_mode_'+index+']').prop("disabled", false);
            $('input[name=school_distance_'+index+']').prop("disabled", false);
        } else {
            $('select[name=transport_mode_'+index+']').prop("disabled", true);
            $('input[name=school_distance_'+index+']').prop("disabled", true);
        }
    });
    //EOC: If commuting outside is selected yes then only transportation and school distance fields will be enabled. By Akash Roshan On 11-November-2020 PM ID: 119819
    
    //BOC: To enable the duration option on basis of selection of "Strategy for Mainstreaming of OoSC"
    $(document).on('change', 'select[name^=plan_enrolment_status_]', function () {
        var selection = $(this).val();
        var field_name = $(this).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection == '256' || selection == '261' || selection == '262' || selection == '371'){
            $('select[name=plan_enrolment_duration_'+index+']').prop("disabled", false);
        } else {
            $('select[name=plan_enrolment_duration_'+index+']').prop("disabled", true);
            $('select[name=plan_enrolment_duration_'+index+']').val("");
            $('select[name=plan_enrolment_duration_'+index+']').trigger('change');
        }
    });
    //EOC: To enable the duration option on basis of selection of "Strategy for Mainstreaming of OoSC"
    
    //BOC: To enable the covid reason option if selected yes in covid status
    $(document).on('change', 'select[name^=covid_status_]', function () {
        var selection = $(this).val();
        var field_name = $(this).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection == '355'){
            $('select[name=covid_impact_reason_'+index+']').prop("disabled", false);
        } else {
            $('select[name=covid_impact_reason_'+index+']').prop("disabled", true);
            $('select[name=covid_impact_reason_'+index+']').val("");
            $('select[name=covid_impact_reason_'+index+']').trigger('change');
        }
    });
    //EOC: To enable the covid reason option if selected yes in covid status
    
    //BOC: Added by Arihant Jain on 12-December-2020 to select dropout class on basis of age
    function dropout_class_validation(index){

            var selected_age = $('#age_'+index).val();
            //added changes to replace the labels with the values instead for classes. By Saurav Choudhary on 19-Jan-2022. Bug #127320
            //var selected_option = $("#dropout_class_"+index+" option:selected").text();
            var selected_dropout_option_label = $("#dropout_class_"+index+" option:selected").text();
            var selected_option = $("#dropout_class_"+index+" option:selected").val();
            
            //if(selected_option.trim() == '1-Pre-School'){
            if(selected_option == 229){
                    if(selected_age < 3){
                            $("#dropout_class_"+index).select2("val", "0");
                            swal("Error!", "The selected dropout class is not valid according to age!", "error", {
                              button: "Ok",
                            });
                    }
            }else{
                    var selected_option_splitted = selected_dropout_option_label.trim().split(" ");
                    var selected_class = selected_option_splitted[1];
                    var selected_class_cal = parseInt(selected_class) + 4;
                    if(selected_class_cal > selected_age){
                            $("#dropout_class_"+index).select2("val", "0");
                            swal("Error!", "The selected dropout class is not valid according to age!", "error", {
                              button: "Ok",
                            });
                    }
            }
    }
    //EOC: Added by Arihant Jain on 12-December-2020 to select dropout class on basis of age
    
    //BOC: Added by Arihant Jain on 28-January-2021 to select enrolled class on basis of age
    function enrolled_class_validation(index){

            var selected_age = $('#age_'+index).val();
            //added changes to replace the labels with the values instead for classes. By Saurav Choudhary on 19-Jan-2022. Bug #127320
            //var selected_option = $("#enrolled_class_"+index+" option:selected").text();
            var selected_enrolled_option_label = $("#enrolled_class_"+index+" option:selected").text();
            var selected_option = $("#enrolled_class_"+index+" option:selected").val();

    if(selected_option != ""){
            //if(selected_option.trim() == '1-Pre-School'){
            if(selected_option == 229){
                    if(selected_age < 3){
                            $("#enrolled_class_"+index).select2("val", "0");
                            swal("Error!", "The selected enrolled class is not valid according to age!", "error", {
                              button: "Ok",
                            });
                    }
            }else{
                    //BOC: Made changes by Arihant Jain on 09-Feb-2021 to validate the selected class on basis of selected educational status
                    var selected_educational_status = $('#education_status_'+index).val();
                    if(selected_educational_status == '346' || selected_educational_status == '347'){
                        $("#enrolled_class_"+index).select2("val", "0");
                        swal("Error!", "The selected enrolled class is not valid according to age!", "error", {
                          button: "Ok",
                        });
                        
                    }
                    //EOC: Made changes by Arihant Jain on 09-Feb-2021 to validate the selected class on basis of selected educational status
                    else{
                        var selected_option_splitted = selected_enrolled_option_label.trim().split(" ");
                        var selected_class = selected_option_splitted[1];
                        var selected_class_cal = parseInt(selected_class) + 4;
                        if(selected_class_cal > selected_age){
                                $("#enrolled_class_"+index).select2("val", "0");
                                swal("Error!", "The selected enrolled class is not valid according to age!", "error", {
                                  button: "Ok",
                                });
                        }
                    }
            }
        }
    }
    //EOC: Added by Arihant Jain on 28-January-2021 to select enrolled class on basis of age
    
    //BOC: Get the covid reason on basis of gender selection
    function change_covid_reasons(data) {
        var selection = $(data).val();
        var field_name = $(data).attr('name');
        var pos = field_name.lastIndexOf('_');
        var index = field_name.substring(pos+1);
        if(selection != ''){
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'getCovidReasonOptionsOnBasisOfGender')); ?>",
                data: 'gender='+selection,
                complete: function () {
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                },
                success: function (data) {
                    if (data != '') {
                        data = $.parseJSON(data);
                        $("#covid_impact_reason_"+index).html(data.covidReasonOptions);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                }
            });
        }
    }
    //EOC: Get the covid reason on basis of gender selection
    
</script>
