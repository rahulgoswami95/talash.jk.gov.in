<?php
    echo $this->element('export');
?>
<form name="OoscUser" id="search_user" action="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'lists')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'users')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($user_search_details['OoscUser']['search_term']) ? $user_search_details['OoscUser']['search_term'] : ''));
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // User Types
                $user_type_options = array('0'=>'All');
                if (isset($user_type_details)) {
                    foreach ($user_type_details as $user_type) {
                        $user_type_options[$user_type['OoscUserType']['out_id']] = $user_type['OoscUserType']['out_user_type'];
                    }
                }
                echo $this->Form->input('user_type', array(
                        'options' => $user_type_options,
                        'class'=>'form-control select',
                        'id' => 'user_type',
                        'label' => 'User Type',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($user_search_details['OoscUser']['user_type']) ? $user_search_details['OoscUser']['user_type'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Status
                $status_options = array('0' => 'All', '1' => 'Enabled', '2' => 'Disabled');
                echo $this->Form->input('status', array(
                        'options' => $status_options,
                        'class'=>'form-control select',
                        'id' => 'status',
                        'label' => 'Status',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($user_search_details['OoscUser']['status']) ? $user_search_details['OoscUser']['status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "users", "action" => "lists")).'\')'));
                echo $this->Form->button('Filter', array('type' => 'submit','class'=>'btn btn-success ml-10','name' =>"filter",'value' => '1'));
                ?>
            </div>
        </div>
        <div class="table-responsive">
            <?php echo $this->element('table_list_counter'); ?>
            <div class="wrapper_top">
                <div class="div_top"></div>
            </div>
            <div class="wrapper_bottom">
                <div class="div_bottom">
                <table id="basic-table" class="table table-striped table-hover" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>
                                <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_user_first_name','title' => 'Name')); ?>
                            </th>
                            <th>
                                <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_user_name','title' => 'Username')); ?>
                            </th>
                            <th>
                                <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_user_unique_code','title' => 'Employee Id')); ?>
                            </th>
                            <th>
                                <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_email_id','title' => 'Email')); ?>
                            </th>
                            <th>
                                <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_contact_no','title' => 'Contact No.')); ?>
                            </th>
                            <th>User Type</th>
                            <th>
                                <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_status','title' => 'Status')); ?>
                            </th>
                            <th>
                                 <?php echo $this->element('pagination_sort',array('field'=>'OoscUser.ou_date_added','title' => 'Added/Updated On')); ?>
                            </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $status_value ='';
                        $record_counter = $startRecord - 1;
                        if (isset($results) && count($results) > 0) {
                            foreach ($results as $result) {
                                $record_counter++;
                                $id = $result['OoscUser']['ou_id'];
                                $first_name = $result['OoscUser']['ou_user_first_name'];
                                $last_name = $result['OoscUser']['ou_user_last_name'];
                                $username = $result['OoscUser']['ou_user_name'];
                                $user_unique_code = (isset($result['OoscUser']['ou_user_unique_code']) && !empty($result['OoscUser']['ou_user_unique_code'])) ? $result['OoscUser']['ou_user_unique_code'] : 'NA';
                                $email = (isset($result['OoscUser']['ou_email_id']) && !empty($result['OoscUser']['ou_email_id'])) ? $result['OoscUser']['ou_email_id'] : 'NA';
                                $contact_no = (isset($result['OoscUser']['ou_user_contact_no']) && !empty($result['OoscUser']['ou_user_contact_no'])) ? $result['OoscUser']['ou_user_contact_no'] : 'NA';
                                $user_type = $result['OoscUserType']['out_user_type'];
                                $status = $result['OoscUser']['ou_status'];
                                $status_value = ($status == true) ? 'Enabled' : 'Disabled';
                                $added_date = date("d-M-Y", strtotime($result['OoscUser']['ou_date_updated']));
                                ?>
                        <tr>
                            <td><?php echo $record_counter;?></td>                                                    
                            <td><?php echo $first_name . ' ' . $last_name;?></td>
                            <td><?php echo $username;?></td> 
                            <td><?php echo $user_unique_code;?></td>
                            <td><?php echo $email;?></td>                            
                            <td><?php echo $contact_no; ?></td>
                            <td><?php echo $user_type;?> </td>
                            <td><span class="label<?php if($status == true) {echo ' bg-success';}else if($status == false){ echo ' bg-danger';}?>"><?php echo $status_value; ?></span></td>
                            <td><?php echo $added_date; ?></td>
                            <td class="text-center">
                                <ul class="icons-list">       
                                    <?php 
                                    if(count($results)<3){
                                    ?>
                                     <li class="dropdown dropup">
                                    <?php    
                                    }else{
                                        if(count($results) - $record_counter < 3){ ?>
                                        <li class="dropdown dropup">
                                        <?php } else { ?>
                                        <li class="dropdown">    
                                    <?php } }?>
                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                            <i class="icon-menu9"></i>
                                        </a>

                                        <ul class="dropdown-menu dropdown-menu-right">
                                            <li><a href="<?php echo $this->Html->Url(array('controller' => 'users', 'action' => 'addUser', 'edit', $id)); ?>"><i class="icon-pencil"></i> Edit</a></li>
                                            
                                            <?php if ($status == true) {
                                                ?>
                                                <li><a href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'status', 'user', $id, 0)); ?>"><i class="icon-cross2"></i>Disable</a></li>
                                            <?php } else {
                                                ?>
                                                <li><a href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'status', 'user', $id, 1)); ?>"><i class="icon-checkmark4"></i>Enable</a></li>
                                                <?php
                                            }
                                            ?>
                                            <?php //Added the Reset Password functionality as asked by J&K Team. By Arihant Jain on 27-Sep-2021 (PM ID: 124804) ?>
                                            <li><a href="<?php echo $this->Html->Url(array('controller' => 'users', 'action' => 'resetPasswordRequestByAdmin', 'resetByAdmin', $id)); ?>"><i class="icon-reset"></i> Reset Password</a></li>
                                            
                                            <li><a href="<?php echo $this->Html->Url(array('controller' => 'users', 'action' => 'addUserArea', $id)); ?>"><i class="icon-pencil"></i> Map Area</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                        <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="10"><?php echo $norecord; ?></td>
                                </tr>
                                <?php
                            }
                        ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
     <?php echo $this->element('table_paginator'); ?>
    </div>
</div>
</form>
