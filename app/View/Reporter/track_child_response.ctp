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
    <div class="statusReport">
        <div class="wizard">
            <div class="steps clearfix">
                <ul class="stepy-header">
                    <li style="cursor: default;" class="reported-validated" >
                            <div><i class="icon-checkmark4"></i></div>
                            <span>Child Reported</span>
                    </li>
                    <li style="cursor: default;" <?php if(in_array($child_data_to_display['child_status'], [ 1, 2, 3])){?> class="reported-validated" <?php }else{ ?> class="invalid" <?php } ?> >
                            <div><i class="icon-<?php if(in_array($child_data_to_display['child_status'], [ 1, 2, 3])){echo 'checkmark4';}else{echo 'cross2';} ?>"></i></div>
                            <span><?php echo Configure::read('CHILD_STATUS_'.$child_data_to_display['child_status']);?></span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="panel panel-default add-campaign-panel" id="top_div">
            <div class="panel-body track-child-response">
                <h5 class="panel-title mb-20 form-wizard-title text-semibold"> Child Status Report</h5>
                <div class="row m-0 pb-10 row-border-bottom-dark">
                    <div class="form-details-33">
                        <span class="dataTitle">Child Status:</span>
                        <?php if(isset($child_data_to_display['child_status'])){?>
                            <span class="dataValue badge <?php if(in_array($child_data_to_display['child_status'], [ 1, 2, 3])){echo 'badge-success';}else{echo 'badge-warning';}?>"><?php echo Configure::read('CHILD_STATUS_'.$child_data_to_display['child_status']);?></span>
                        <?php }?>
                    </div>
                    <div class="form-details-33">
                        <span class="dataTitle">Registration Id:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['registration_id']);?></span>
                    </div>
                    <div class="form-details-33">
                        <span class="dataTitle">Child Reported Date:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['child_reported_date']);?></span>
                    </div>
                </div>
                
                <div class="row m-0 pt-10 row-border-bottom">
                    <div class="form-details">
                        <span class="dataTitle">Reporter's Name:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['reporter_name']);?></span>
                    </div>
                    <div class="form-details">
                        <span class="dataTitle">Reporter's Mobile Number:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['reporter_phone_number']);?></span>
                    </div>
                </div>
                <div class="row m-0 row-border-bottom">
                    <div class="form-details">
                        <span class="dataTitle">Reporter's Email:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['reporter_email']);?></span>
                    </div>
                
                    <?php if($child_data_to_display['reporter_type'] == 1){?>
                    <div class="form-details">
                        <span class="dataTitle">Reporter Type:</span>
                        <span class="dataValue">Individual</span>
                    </div>
                </div>
                <div class="row m-0 pb-10 row-border-bottom-dark">
                    <div class="form-details">
                        <span class="dataTitle">Reporter's Address:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['reporter_address']);?></span>
                    </div>
                </div>
                    <?php } elseif($child_data_to_display['reporter_type'] == 2) {?>
                    <div class="form-details">
                        <span class="dataTitle">Reporter Type:</span>
                        <span class="dataValue">Organizational</span>
                    </div>
                </div>
                <div class="row m-0 pb-10 row-border-bottom-dark">
                    <div class="form-details">
                        <span class="dataTitle">Reporter's Organization's Name:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['reporter_organization_name']);?></span>
                    </div>
                    <div class="form-details">
                        <span class="dataTitle">Reporter's Organization's Address:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['reporter_organization_address']);?></span>
                    </div>
                </div>
                <?php }?>
            <div class="row m-0 pt-10 row-border-bottom">
                <div class="form-details">
                    <span class="dataTitle">Name of the Child:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['name_of_child']);?></span>
                </div>
                <div class="form-details">
                    <span class="dataTitle">Father Name:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['father_name']);?></span>
                </div>
            </div>
            <div class="row m-0 row-border-bottom">
                <div class="form-details">
                    <span class="dataTitle">Mother Name:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['mother_name']);?></span>
                </div>
                <div class="form-details">
                    <span class="dataTitle">Gender:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['child_gender']);?></span>
                </div>
            </div>
            <div class="row m-0 row-border-bottom">
                <div class="form-details">
                    <span class="dataTitle">Age:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['age_of_child']);?></span>
                </div>
                <div class="form-details">
                    <span class="dataTitle">Phone Number:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['phone_number']); echo ' '; if($child_data_to_display['phone_number'] != 'NA'){print_r($child_data_to_display['phone_owner']);}?></span>
                </div>
            </div>
            
            <div class="row m-0 row-border-bottom-dark">
                <div class="form-details">
                    <span class="dataTitle">Child belongs to other state:</span>
                    <span class="dataValue"><?php if($child_data_to_display['child_belongs_to_other_state'] == 1){ echo 'Yes'; } else { echo 'No'; }?></span>
                </div>
            </div>
            <h5 class=" mb-20 mt-20"> Current Address</h5>
            <div class="row m-0 row-border-bottom">
                <div class="form-details">
                    <span class="dataTitle">District:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['district']);?></span>
                </div>
                <div class="form-details">
                    <span class="dataTitle">Block:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['block']);?></span>
                </div>
            </div>
            <div class="row m-0 row-border-bottom-dark">
                <div class="form-details">
                    <span class="dataTitle">Village:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['village']);?></span>
                </div>
                <div class="form-details ">
                    <div style="float: left;">
                    <span class="dataTitle">Address:</span>
                    </div>
                    <div style="float: left;">
                    <span class="dataValue" style="    white-space: pre-wrap;"><?php print_r($child_data_to_display['address_of_child']);?></span>
                    </div>
                </div>
            </div>
            <!--show permanent address only when child does not belong to other state-->
            <?php //if($child_data_to_display['child_belongs_to_other_state'] != 1){ ?>
            <h5 class=" mb-20 mt-20 "> Permanent Address <?php if($child_data_to_display['same_as_correspondence'] == 1){ echo "<small class='display-inline'> [Same as Current Address]</small>"; }?></h5>
            <div class="row m-0  row-border-bottom">
                    <div class="form-details">
                        <span class="dataTitle">District:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['district_permanent']);?></span>
                    </div>
                    <div class="form-details">
                        <span class="dataTitle">Block:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['block_permanent']);?></span>
                    </div>
                </div>
                <div class="row m-0 row-border-bottom-dark">
                    <div class="form-details">
                        <span class="dataTitle">Village:</span>
                        <span class="dataValue"><?php print_r($child_data_to_display['village_permanent']);?></span>
                    </div>
                    <div class="form-details ">
                        <div style="float: left;">
                        <span class="dataTitle">Address:</span>
                        </div>
                        <div style="float: left;">
                        <span class="dataValue" style="    white-space: pre-wrap;"><?php print_r($child_data_to_display['child_address_permanent']);?></span>
                        </div>
                    </div>
                </div>
            <?php //}?>    
            <div class="row m-0 pt-10 row-border-bottom">
                <div class="form-details fullWidth">
                    <span class="dataTitle">Child Current Location:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['where_child_is_currently']);?></span>
                </div>
            </div>
            <div class="row m-0  row-border-bottom">
                <div class="form-details fullWidth">
                    <span class="dataTitle">Child Current Status:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['current_status_of_child']);?></span>
                </div>
            </div>
            <div class="row m-0 pb-10 row-border-bottom-dark">
                <div class="form-details fullWidth">
                    <span class="dataTitle">Source of Information:</span>
                    <span class="dataValue"><?php print_r($child_data_to_display['source_of_info']);?></span>
                </div>
            </div>
            </div>
            <div class="panel-footer mb-20" style="border:0;background-color: #fff;">
                <div class="text-center">
                    <a href="#" class="btn btn-primary" onclick="generate_updated_pdf(<?php print_r($child_data_to_display['child_id']);?>)">Download Acknowledgement</a>
                </div>
            </div>
        </div>		
    </div>
</div>
<script>
    //function to generate latest pdf for the tracked child and download it
    function generate_updated_pdf(id){
        if(id != ''){
            //Show loader and its overlay
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Html->url(array('controller' => 'app', 'action' => 'createChildPdf')); ?>", //Your required php page
                data: "id=" + id + "&type=acknowledgement", //pass your required data here
                success: function (response) { //You obtain the response that you echo from your controller
                    //redirect the user to newly created pdf
                    //hide loader and its overlay
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                    window.open(response, '_blank' // <- This is what makes it open in a new window.
                      );
                },
                error: function () {
                    alert("Failed to download the acknowledgement");
                }
            });
        }
    }
</script>