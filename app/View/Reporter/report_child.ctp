<!-- Content area -->
<div class="content">
    <div class="loader-overlay"></div>
    <div class="loader">
        <?php echo $this->Html->image('loader.gif', array('alt' => 'loading...')); ?>
    </div>   
    <style>
        .form-control[readonly] {
            cursor: not-allowed;
        }
        .pickadate-accessibility {
            cursor: pointer !important;
        }
    </style>
    <!--BOC Monika 23032021-->
    <div class="middleChildForm">
        <form name="form_childdetails" id="form_childdetails" class="validateJs" enctype="multipart/form-data" method="post">
            <?php echo $this->MyForm->csrfField();?>
            <div class="panel panel-default add-campaign-panel" id="top_div">
                <div class="panel-body">
                    <div class="default_layout">
                        <div class="default_step">
                            <!--School Details-->
                            <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">1</span> Reporter Details <small class="display-block">Fill up the fields given below</small></h5>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="reporterName">Reporter's Name<span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control" id="reporterName" name="reporterName" data-rule-requiredMin2Max255="true" value=""/>
                                        <span class="help-block">Enter name of person who is entering the details.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="reporterNumber">Reporter's Mobile Number<span class="text-danger"> *</span></label>
                                        <input type="number" class="form-control" id="reporterNumber" name="reporterNumber" data-rule-mobile="true" value=""/>
                                        <span class="help-block">Enter reporter's contact details.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="reporteremail">Reporter's Email</label>
                                        <input type="text" class="form-control" id="reporteremail" name="reporteremail" data-rule-notRequiredEmail="true" value=""/>
                                        <span class="help-block">Enter reporter's email id.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label for="reporter_type" class="display-block">Reporter Type<span class="text-danger"> *</span></label>
                                        <select type="text" class="form-control select" name="reporter_type" id="reporter_type" data-rule-mandatory="true">
                                            <option value="">Select Reporter Type</option>
                                            <option value="1">Individual</option>
                                            <option value="2">Organizational</option>
                                        </select>
                                        <span class="help-block">Select an option for reporter type.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12" id="reporter_address_field" style="display:none;">
                                    <div class="form-group">
                                        <label for="reporter_address" class="display-block">Reporter's Address </label>
                                        <input type="text" class="form-control" name="reporter_address" id="reporter_address" />
                                        <span class="help-block">Enter the reporter's address.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12" id="reporter_organization_name_field" style="display:none;">
                                    <div class="form-group">
                                        <label for="reporter_organization_name" class="display-block">Reporter's Organization's Name </label>
                                        <input type="text" class="form-control" name="reporter_organization_name" id="reporter_organization_name" />
                                        <span class="help-block">Enter the reporter's organization's name.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12" id="reporter_organization_address_field" style="display:none;">
                                    <div class="form-group">
                                        <label for="reporter_organization_address" class="display-block">Reporter's Organization's Address </label>
                                        <input type="text" class="form-control" name="reporter_organization_address" id="reporter_organization_address" />
                                        <span class="help-block">Enter the reporter's organization's address.</span>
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
                            <!--Child Details-->
                            <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">2</span> Child Details <small class="display-block">Fill up the fields given below</small></h5>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="childName">Name of the child<span class="text-danger"> *</span></label>
                                        <!--household_no-->
                                        <input type="text" class="form-control" name="childName" id="childName" data-rule-requiredMin2Max255="true" value=""/>
                                        <span class="help-block">Enter name of the child.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="household_father_name">Father's Name</label>
                                        <!--household_father_name-->
                                        <input type="text" class="form-control" id="household_father_name" name="household_father_name" data-rule-notRequiredMin2Max255="true" value="" />
                                        <span class="help-block">Enter father name of the child.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="household_mother_name">Mother's Name</label>
                                        <input type="text" class="form-control" id="household_mother_name" name="household_mother_name" data-rule-notRequiredMin2Max255="true" value=""/>
                                        <span class="help-block">Enter mother name of the child.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="childgender">Gender<span class="text-danger"> *</span></label>
                                        <select type="text" class="form-control select" id="childgender" name="childgender" data-rule-mandatory="true">
                                            <option value="">Select child gender</option>
                                            <option value="1">Male</option>
                                            <option value="2">Female</option>
                                            <option value="3">Transgender</option>
                                        </select>
                                        <span class="help-block">Select an option to add the gender of the child.</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="childAge">Age</label>
                                        <select type="text" class="form-control select" id="childAge" name="childAge">
                                            <option value="">Select child age</option>
                                            <!--BOC: calculating the age range from config values. (Saurav Choudhary : saurav.chaudhary@velsof.com)-->
                                            <?php 
                                            $age_range_string = Configure::read('AGE_GROUP');
                                            $age_range_array = explode('-', $age_range_string);
                                            for($i = $age_range_array[0]; $i <= $age_range_array[count($age_range_array) - 1]; $i++){
                                                echo "<option value='".$i."'>".$i."</option>";
                                            }?>
                                            <!--EOC: calculating the age range from config values. (Saurav Choudhary : saurav.chaudhary@velsof.com)-->
                                        </select>
                                        <span class="help-block">Select an option to add the age of the child.</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="phone_owner">Phone Owner</label>
                                        <div class="p-5">
                                        <input type="radio"  id="phone_owner_parent" name="phone_owner" value="2" checked>
                                        <label for="phone_owner_parent">Parent</label>
                                        <input type="radio"  id="phone_owner_child" name="phone_owner" value="1">
                                        <label for="phone_owner_child">Child</label>&ensp;
                                        </div>
                                        <span class="help-block">Select an option to add the gender of the child.</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="household_mobile">Phone Number (Parent/Child)</label>
                                        <input type="number" class="form-control" id="household_mobile" name="household_mobile" data-rule-notRequiredMobile="true" value=""/>
                                        <span class="help-block">Enter contact details of the child.</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row" style="border-top:1px solid #ddd; border-bottom:1px solid #ddd; margin: 15px 0px;" id="correspondence_address">
                                <h6 class="mb-10">Current Address</h6>
                                <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                    <input type="checkbox" name="child_belongs_to_other_state" id="child_belongs_to_other_state" value="1">
                                    <label for="child_belongs_to_other_state"> Child belongs to other State</label>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <!--<div class="form-group">-->
                                    <?php
                                    // District
                                    $district_options = array();
                                    if (isset($district_details) && !empty($district_details)) {
                                        foreach ($district_details as $district_detail) {
                                            $district_options[$district_detail['OoscDistrict']['od_id']] = $district_detail['OoscDistrict']['od_district_name'];
                                        }
                                    }
                                    ?>
                                    <?php
                                    echo $this->Form->input('district_id', array(
                                        'options' => $district_options,
                                        'class' => 'form-control select',
                                        'label' => 'District <span class="text-danger"> *</span>',
                                        'data-rule-mandatory' => 'true',
                                        'div' => array('class' => 'form-group form-group-reporter-page'),
                                        //'value'=> isset($disecode_details['OoscDiseCode']['odc_district_id']) && !empty($disecode_details['OoscDiseCode']['odc_district_id']) ? $disecode_details['OoscDiseCode']['odc_district_id'] : '',
                                        'onchange' => 'get_blocks(\'' . $this->Html->url(array("controller" => "systems", "action" => "getBlocks")) . '\', this.value, \'block\',false,false,\'\')',
                                        'empty' => 'Select District'
                                            )
                                    );
                                    ?>
                                    <span class="help-block">Select an option to add your district.</span>
                                    <!--</div>-->
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <!--<div class="form-group">-->
                                    <?php
                                    // Blocks
                                    $block_options = array();
                                    if (isset($block_details) && !empty($block_details)) {
                                        foreach ($block_details as $block_detail) {
                                            $block_options[$block_detail['OoscBlock']['ob_id']] = $block_detail['OoscBlock']['ob_block_name'];
                                        }
                                    }
                                    echo $this->Form->input(
                                            'block', array(
                                        'options' => $block_options,
                                        'id' => 'block',
                                        'class' => 'form-control select',
                                        'label' => 'Block<span class="text-danger"> *</span>',
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        //'value' => isset($disecode_details['OoscDiseCode']['odc_block_id']) && !empty($disecode_details['OoscDiseCode']['odc_block_id']) ? $disecode_details['OoscDiseCode']['odc_block_id'] : '',
                                        'empty' => 'Select Block',
                                        'onchange' => 'get_villages_by_block(\'' . $this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")) . '\', this.value, \'village\', false, false, \'\', 0)',
                                            )
                                    );
                                    ?>
                                    <span class="help-block">Select an option to add your block.</span>
                                    <!--</div>-->
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <!--<div class="form-group">-->
                                    <?php
                                    // Village
                                    $village_options = array();
                                    if (isset($village_details) && !empty($village_details)) {
                                        foreach ($village_details as $village_detail) {
                                            $village_options[$village_detail['OoscVillage']['ov_id']] = $village_detail['OoscVillage']['ov_village_name'];
                                        }
                                    }
                                    echo $this->Form->input(
                                            'village', array(
                                        'options' => $village_options,
                                        'id' => 'village',
                                        'class' => 'form-control select',
                                        'label' => 'Village/Ward<span class="text-danger"> *</span>',
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        //'value' => isset($disecode_details['OoscDiseCode']['odc_village_id']) && !empty($disecode_details['OoscDiseCode']['odc_village_id']) ? explode(',', $disecode_details['OoscDiseCode']['odc_village_id']) : '',
                                        'empty' => 'Select Village',
                                        //'onchange' => 'get_habitations(\'' . $this->Html->url(array("controller" => "systems", "action" => "getHabitations")) . '\', this.value, \'habitation\',false,false,\'\',true)',
                                            )
                                    );
                                    ?>
                                    <span class="help-block">Select an option to add your village.</span>
                                    <!--</div>-->
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="address_lane1">Current Address<span class="text-danger"> *</span></label>
                                        <textarea rows="2" class="form-control" id="address_lane1" name="address_lane1" data-rule-mandatory="true" rows="1"></textarea>
                                        <span class="help-block">Enter details of current address.</span>
                                    </div>
                                </div>
                            </div>
                            <!--BOC: Added new block of permanent address. By Saurav Choudhary on 13-May-2021-->
                            <div class="row" style="border-bottom:1px solid #ddd; margin: 15px 0px;" id="permanent_address">
                                <h6 class="mb-10">Permanent Address</h6>
                                <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                    <input type="checkbox" name="same_as_correspondence" id="same_as_correspondence" value="1">
                                    <label for="same_as_correspondence"> Same as Current Address</label>
                                </div>
                                <div id="permanent_address_div">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <!--<div class="form-group">-->
                                    <?php
                                    // District
                                    $district_options = array();
                                    if (isset($district_details) && !empty($district_details)) {
                                        foreach ($district_details as $district_detail) {
                                            $district_options[$district_detail['OoscDistrict']['od_id']] = $district_detail['OoscDistrict']['od_district_name'];
                                        }
                                    }
                                    ?>
                                    <?php
                                    echo $this->Form->input('district_permanent', array(
                                        'id' => 'district_permanent',
                                        'options' => $district_options,
                                        'class' => 'form-control select',
                                        'label' => 'District <span class="text-danger"> *</span>',
                                        'data-rule-mandatory' => 'true',
                                        'div' => array('class' => 'form-group form-group-reporter-page'),
                                        //'value'=> isset($disecode_details['OoscDiseCode']['odc_district_id']) && !empty($disecode_details['OoscDiseCode']['odc_district_id']) ? $disecode_details['OoscDiseCode']['odc_district_id'] : '',
                                        'onchange' => 'get_blocks(\'' . $this->Html->url(array("controller" => "systems", "action" => "getBlocks")) . '\', this.value, \'block_permanent\',false,false,\'\')',
                                        'empty' => 'Select District'
                                            )
                                    );
                                    ?>
                                    <span class="help-block">Select an option to add your district.</span>
                                    <!--</div>-->
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <!--<div class="form-group">-->
                                    <?php
                                    // Blocks
                                    $block_options = array();
                                    if (isset($block_details) && !empty($block_details)) {
                                        foreach ($block_details as $block_detail) {
                                            $block_options[$block_detail['OoscBlock']['ob_id']] = $block_detail['OoscBlock']['ob_block_name'];
                                        }
                                    }
                                    echo $this->Form->input(
                                            'block_permanent', array(
                                        'options' => $block_options,
                                        'id' => 'block_permanent',
                                        'class' => 'form-control select',
                                        'label' => 'Block<span class="text-danger"> *</span>',
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        //'value' => isset($disecode_details['OoscDiseCode']['odc_block_id']) && !empty($disecode_details['OoscDiseCode']['odc_block_id']) ? $disecode_details['OoscDiseCode']['odc_block_id'] : '',
                                        'empty' => 'Select Block',
                                        'onchange' => 'get_villages_by_block(\'' . $this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")) . '\', this.value, \'village_permanent\', false, false, \'\', 0)',
                                            )
                                    );
                                    ?>
                                    <span class="help-block">Select an option to add your block.</span>
                                    <!--</div>-->
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <!--<div class="form-group">-->
                                    <?php
                                    // Village
                                    $village_options = array();
                                    if (isset($village_details) && !empty($village_details)) {
                                        foreach ($village_details as $village_detail) {
                                            $village_options[$village_detail['OoscVillage']['ov_id']] = $village_detail['OoscVillage']['ov_village_name'];
                                        }
                                    }
                                    echo $this->Form->input(
                                            'village_permanent', array(
                                        'options' => $village_options,
                                        'id' => 'village_permanent',
                                        'class' => 'form-control select',
                                        'label' => 'Village/Ward<span class="text-danger"> *</span>',
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        //'value' => isset($disecode_details['OoscDiseCode']['odc_village_id']) && !empty($disecode_details['OoscDiseCode']['odc_village_id']) ? explode(',', $disecode_details['OoscDiseCode']['odc_village_id']) : '',
                                        'empty' => 'Select Village',
                                        //'onchange' => 'get_habitations(\'' . $this->Html->url(array("controller" => "systems", "action" => "getHabitations")) . '\', this.value, \'habitation\',false,false,\'\',true)',
                                            )
                                    );
                                    ?>
                                    <span class="help-block">Select an option to add your village.</span>
                                    <!--</div>-->
                            </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="address_lane1_permanent">Permanent Address<span class="text-danger"> *</span></label>
                                        <textarea rows="2" class="form-control" id="address_lane1_permanent" name="address_lane1_permanent" data-rule-mandatory="true" rows="1"></textarea>
                                        <span class="help-block">Enter details of permanent address.</span>
                                    </div>
                                    </div>
                                </div>
                            </div>  
                            <!--EOC: Added new block of permanent address. By Saurav Choudhary on 13-May-2021-->
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="child_current_location">Child Location/ Landmark/ Nearest School <?php if(isset($child_current_location_tooltip) && !empty($child_current_location_tooltip)){  echo '<i class="icon-info22 custom-tooltip"><span class="custom-tooltiptext">'.$child_current_location_tooltip.'</span></i>';}?></label>
                                        <input type="text" class="form-control" id="child_current_location" name="child_current_location" data-rule-notRequiredMin2Max255="true" value=""/>
                                        <span class="help-block">Enter where did you meet the child.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="child_current_status">Child Current Status <?php if(isset($child_current_status_tooltip) && !empty($child_current_status_tooltip)){ echo '<i class="icon-info22 custom-tooltip"><span class="custom-tooltiptext">'.$child_current_status_tooltip.'</span></i>';}?></label>
                                        <input type="text" class="form-control" id="child_current_status" name="child_current_status" data-rule-notRequiredMin2Max255="true" value=""/>
                                        <span class="help-block">Enter the working status of the child when you met him/her.</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label class="display-block" for="source_of_info">Source of Information<span class="text-danger"> *</span></label>
                                        <select type="text" class="form-control select" id="source_of_info" name="source_of_info" data-rule-mandatory="true">
                                            <option value="">Select Source of Information</option>
                                            <option value="1">By Child</option>
                                            <option value="2">By Survey</option>
                                        </select>
                                        <span class="help-block">Select suitable source of information</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--BOC: block to show google reCaptcha just before save/cancel buttons (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
            <div id="google_recaptcha" class="g-recaptcha mt-20" data-sitekey="<?php echo Configure::read('RECAPTCHA_SITE_KEY');?>" style="text-align: -webkit-center;"></div>
            <!--EOC: block to show google reCaptcha just before save/cancel buttons (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
            <div class="row">
                <div class="col-sm-12 mt-20 mb-20 text-center">
                    <input type="hidden" name="survey_id" id="survey_id" value="" />
                    <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'chooseOptions')); ?>" class="btn btn-default mr-10">Cancel</a>
                    <input type="hidden" name="current_index" id="current_index" value="1" />
                    <input type="hidden" name="approval_status" id="approval_status" value="1" />
                    <input type="button" class="btn btn-success" name="saveAndFininsh" value="Save and Finish" onclick="saveChildInformation(this)"/>
                </div>
            </div>
        </form>
    </div>
    <script>
        function saveChildInformation(buttonName) {
            if (buttonName != '') {
                var current_index = 1;
                $(".validation-error-label").remove();
                if ($("#form_childdetails").valid()) {
                    //reCaptcha check
                    if (grecaptcha.getResponse() == ""){
                        //if captcha not solved, show #captchaerrormodal modal
                        $('.captchaerrormodal').modal('show');
                    } else {
                        //a datastring for the whole form fields
                        var datastring = $("#form_childdetails").serialize();
                        //add ajax call here to check details of the child if they exists or not
                        //Show loader and its overlay
                        $(".loader-overlay").show();
                        $(".loader").show();
                        $.ajax({
                            type: "POST",
                            url: "<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'checkChild')); ?>",
                            data: datastring + '&current_index=' + current_index,
                            success: function (data) {
                                if (data != '') {
                                    if (data == 'duplicate') {
                                        //hide loader and its overlay
                                        $(".loader-overlay").hide();
                                        $(".loader").hide();
                                        $('.warningmodal').modal('show');
                                    } else if (data == 'unique') {
                                        //if the data is found to be unique, make entry in DB
                                        $.ajax({
                                            type: "POST",
                                            url: "<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'reportChild')); ?>",
                                            data: datastring + '&current_index=' + current_index,
                                            success: function (data) {
                                                data = $.parseJSON(data);
                                                if(data.status == 'success'){
                                                    //hide loader and its overlay
                                                    $(".loader-overlay").hide();
                                                    $(".loader").hide();
                                                    //set html of achnowledgement modal
                                                    $(".acknowledgement_child_name").html(data.childName);
                                                    $(".acknowledgement_report_id").html(data.reportId);
                                                    $(".acknowledgement_reporter_mobile").html(data.reporterNumber);
                                                    //show acknowledgement modal
                                                    $('.reportmodal').modal('show');
                                                    //set download acknowledgement link on modal button
                                                    var link = '<?php echo Configure::read('SITE_URL');?>'+'files/public_interface/reported_child_pdf/'+data.reportId+'_reported_child.pdf';
                                                    $('#download_acknowledgement').attr('href', link);
                                                    $('.warningmodal').modal('hide');
                                                    //reset form fields
                                                    $("#form_childdetails").trigger("reset");
                                                    //reset form select2 fields
                                                    $('#form_childdetails select').select2("val", "");
                                                } else {
                                                    //show error modal
                                                    $('.errormodal').modal('show');
                                                    $('.reportmodal').modal('hide');
                                                    $('.warningmodal').modal('hide');
                                                }
                                            },
                                            error: function (xhr, ajaxOptions, thrownError) {
                                            }
                                        });

                                    }
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                            }
                        });
                        //$("#form_childdetails").trigger("reset");
                    }
                } else {
                    $('html, body').animate({
                        scrollTop: ($('.error').offset().top - 300)
                    }, 1500);
                }
            }
            return false;
        }
        $('document').ready(function () {
            $('.form-control, .custom-file-type, input[type="radio"], input[type="checkbox"]').click(function () {
                var controlId = $(this).attr('id');
                $('.fieldsInfo').find('.active').removeClass('active');
                $('.fieldsInfo').find('.' + controlId).addClass('active')
            });

            $('body').on('click', '.select2-selection__rendered', function () {
                var controlId = $(this).parents('.form-group').find('select').attr('id');
                $('.fieldsInfo').find('.active').removeClass('active');
                $('.fieldsInfo').find('.' + controlId).addClass('active')
            });
            
            $('#reporter_type').change(function () {
                var selectedId = $(this).val();
                if (selectedId == '1') {
                    //show reporter address field
                    $('#reporter_address_field').show();
                    //hide reporter organization name and address fields
                    $('#reporter_organization_name_field').hide();
                    $('#reporter_organization_address_field').hide();
                }
                else if(selectedId == '2') {
                    //show reporter organization name and address fields
                    $('#reporter_organization_name_field').show();
                    $('#reporter_organization_address_field').show();
                    //hide reporter address field
                    $('#reporter_address_field').hide();
                } else {
                    //hide all fields when no option is selected
                    $('#reporter_address_field').hide();
                    $('#reporter_organization_name_field').hide();
                    $('#reporter_organization_address_field').hide();
                }
            })

            $('#ModalNoSelected').click(function () {
                //a datastring for the whole form fields
                var datastring = $("#form_childdetails").serialize();
                //add ajax call to save the details here when 'yes' is clicked on warning modal
                $.ajax({
                    type: "POST",
                    url: "<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'reportChild')); ?>",
                    data: datastring,
                    success: function (data) {
                        data = $.parseJSON(data);
                        if(data.status == 'success'){
                            //set html of achnowledgement modal
                            $(".acknowledgement_child_name").html(data.childName);
                            $(".acknowledgement_report_id").html(data.reportId);
                            $(".acknowledgement_reporter_mobile").html(data.reporterNumber);
                            //show acknowledgement modal
                            $('.reportmodal').modal('show');
                            //set download acknowledgement link on modal button
                            var link = '<?php echo Configure::read('SITE_URL');?>'+'files/public_interface/reported_child_pdf/'+data.reportId+'_reported_child.pdf';
                            $('#download_acknowledgement').attr('href', link);
                            $('.warningmodal').modal('hide');
                            //reset form fields
                            $("#form_childdetails").trigger("reset");
                            //reset form select2 fields
                            $('#form_childdetails select').select2("val", "");
                        } else {
                            //show error modal
                            $('.errormodal').modal('show');
                            $('.reportmodal').modal('hide');
                            $('.warningmodal').modal('hide');
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                    }
                });
                
            });
            
            //BOC: Code added to disable the district, block and village dropdown on click of '' checkbox. By Saurav Choudhary on 13-May-2021
            $('#child_belongs_to_other_state').change(function() {
                //disable the address dropdowns
                if(this.checked) {
                    //$("#district_id").prop("disabled", true);
                    //$("#block").prop("disabled", true);
                    //$("#village").prop("disabled", true);
                    $("#district_permanent").prop("disabled", true);
                    $("#block_permanent").prop("disabled", true);
                    $("#village_permanent").prop("disabled", true);
                    //$("#address_lane1_permanent").prop("disabled", true);
                    $("#same_as_correspondence").prop("disabled", true);
                }
                //enable the address dropdowns
                else {
                    //$("#district_id").prop("disabled", false);
                    //$("#block").prop("disabled", false);
                    //$("#village").prop("disabled", false);
                    $("#district_permanent").prop("disabled", false);
                    $("#block_permanent").prop("disabled", false);
                    $("#village_permanent").prop("disabled", false);
                    //$("#address_lane1_permanent").prop("disabled", false);
                    $("#same_as_correspondence").prop("disabled", false);
                }
            });
            //EOC: Code added to disable the district, block and village dropdown on click of 'Child hails from other State' checkbox. By Saurav Choudhary on 13-May-2021
            
            //BOC: Code to replicate the correpondence address in permanent addresson click of 'Same as Current Address' checkbox. By Saurav Choudhary on 13-May-2021
            $('#same_as_correspondence').change(function() {
                //replicate the correspondence address
                if(this.checked) {
                    //get the values from correspondence address
                    var corres_district = $("#district_id").val();
                    var corres_block = $("#block").val();
                    var corres_village = $("#village").val();
                    var corres_address = $("#address_lane1").val();
                    console.log('c. add.', corres_address);
                    //if all dropdowns are selected
                    if(corres_district != '' && corres_block != '' && corres_village != '' && corres_address != ''){
                        //put the values in permanent address fields
//                        $("#district_permanent").val(corres_district).trigger('change');
//                        $("#block_permanent").val(corres_block).trigger('change');
//                        $("#cluster_permanent").val(corres_village).trigger('change');
//                        $("#address_lane1_permanent").val(corres_address);
                        //disable the permanent address fields
                        $("#district_permanent").prop("disabled", true);
                        $("#block_permanent").prop("disabled", true);
                        $("#village_permanent").prop("disabled", true);
                        $("#address_lane1_permanent").prop("disabled", true);
                        //hide the permanent address fields
                        $("#permanent_address_div").hide();
                    } else {
                        swal("Warning!", "Please fill the Current address completely first!", "error", {
                              button: "Ok",
                            });
                        $('#same_as_correspondence').prop('checked', false);    
                    }
                } else {
                    //enable the permanent address fields
                    $("#district_permanent").prop("disabled", false);
                    $("#block_permanent").prop("disabled", false);
                    $("#village_permanent").prop("disabled", false);
                    $("#address_lane1_permanent").prop("disabled", false);
                    //show the permanent address fields
                    $("#permanent_address_div").show();
                }
            });
            //EOC: Code to replicate the correpondence address in permanent addresson click of 'Same as Current Address' checkbox. By Saurav Choudhary on 13-May-2021
        });
   
    </script>
    <!--BOC: modal to show confirmation message when entered child data already exists in the system (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <div class="modal fade warningmodal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-orange"><i class="icon-warning22"></i> Confirmation Request</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="document.location='chooseOptions'">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <hr style="margin:8px 0">
                <div class="modal-body text-center">		
                    This Child's information is found in our system. If you still want to report the Child, please click on 'Yes' for further process.
                </div>
                <div class="modal-footer text-center">
                    <button type="button" class="btn btn-primary" id="ModalNoSelected">Yes</button>
                    <button type="button" class="btn btn-primary"  data-dismiss="modal" onclick="document.location='chooseOptions'">No</button>
                </div>
            </div>
        </div>
    </div>
    <!--EOC: modal to show confirmation message when entered child data already exists in the system (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <!--BOC: modal to show final acknowledgement when data is saved successfully in the system (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <div class="modal fade reportmodal" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="document.location='chooseOptions'">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success" style="padding:0;">
                        <div class="panel-body text-center">
                            <p><?php if(isset($child_reported_success_message) && !empty($child_reported_success_message)){echo $child_reported_success_message;}?>. Please find the Report ID and Reporter's Mobile Number below to track the child's status.</p>
                        </div>
                    </div>
                    <div class="generatedReport">
                        <div class="reportDetails">
                            <div class="reportLabel">
                                Report ID:
                            </div>
                            <div class="reportValue acknowledgement_report_id">
                                
                            </div>
                        </div>
                        <div class="reportDetails">
                            <div class="reportLabel">
                                Child Name:
                            </div>
                            <div class="reportValue acknowledgement_child_name">
                                
                            </div>
                        </div>
                        <div class="reportDetails">
                            <div class="reportLabel">
                                Reporter's Mobile Number:
                            </div>
                            <div class="reportValue acknowledgement_reporter_mobile">
                                
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer text-center">
                    <a href="#" id="download_acknowledgement" class="btn btn-primary" target="_blank">Download Acknowledgement</a>
                </div>
            </div>
        </div>
    </div>
    <!--EOC: modal to show final acknowledgement when data is saved successfully in the system (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <!--BOC: modal to show error message when data is not saved successfully in the system (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <div class="modal fade errormodal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-orange"><i class="icon-warning22"></i> Error</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <hr style="margin:8px 0">
                <div class="modal-body text-center">		
                    Some error occurred while saving the Child Information. Please try again.
                </div>
                <div class="modal-footer text-center">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--EOC: modal to show error message when data is not saved successfully in the system (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <!--BOC: modal to show warning message when trying to submit form without solving the reCaptcha (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
    <div class="modal fade captchaerrormodal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-orange"><i class="icon-warning22"></i> reCaptcha Verification</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <hr style="margin:8px 0">
                <div class="modal-body text-center">		
                    Please confirm you are not a robot.
                </div>
                <div class="modal-footer text-center">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--EOC: modal to show warning message when trying to submit form without solving the reCaptcha (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)-->
</div>
<!-- /content area -->
