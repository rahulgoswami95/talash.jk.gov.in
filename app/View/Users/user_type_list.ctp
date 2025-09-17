<?php
    echo $this->element('export');
?>
<form name="OoscUserType" id="search_user_type" action="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'userTypeList')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'users_type')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($user_type_search_details['OoscUserType']['search_term']) ? $user_type_search_details['OoscUserType']['search_term'] : ''));
                ?>
            </div>
            <div class="col-md-2 mt-20">
                <?php
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "users", "action" => "userTypeList")).'\')'));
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
                                 <?php echo $this->element('pagination_sort',array('field'=>'OoscUserType.out_user_type','title' => 'User Type')); ?>
                                </th>
                                <th>
                                 <?php echo $this->element('pagination_sort',array('field'=>'OoscUserType.out_date_added','title' => 'Added/Updated On')); ?>
                                </th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $record_counter = $startRecord - 1;
                            if (isset($results) && count($results) > 0) {
                                foreach ($results as $result) {
                                    $record_counter++;
                                    $id = $result['OoscUserType']['out_id'];

                                    $user_type = $result['OoscUserType']['out_user_type'];
                                    $added_date = date("d-M-Y", strtotime($result['OoscUserType']['out_date_updated']));
                                    ?>
                            <tr>
                                <td><?php echo $record_counter; ?></td>                                                    
                                <td><?php echo $user_type; ?></td>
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
                                                <li><a href="<?php echo $this->Html->url(array('controller'=>'users','action'=>'editPermissions','edit',$id))?>"><i class="icon-pencil"></i> Edit Permissions</a></li>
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
                                <td colspan="4"><?php echo $norecord; ?></td>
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
