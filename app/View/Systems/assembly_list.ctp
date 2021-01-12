<?php
    echo $this->element('export');
?>
<form name="OoscAssembly" id="search_assembly" action="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'assemblyList')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'assemblies')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($assembly_search_details['OoscAssembly']['search_term']) ? $assembly_search_details['OoscAssembly']['search_term'] : ''));
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // District
                $district_options = array('0'=>'All');
                if (isset($district_options)) {
                    foreach ($district_details as $district) {
                        $district_options[$district['OoscDistrict']['od_id']] = $district['OoscDistrict']['od_district_name'];
                    }
                }
                echo $this->Form->input('district', array(
                        'options' => $district_options,
                        'class'=>'form-control select',
                        'id' => 'district',
                        'label' => 'District',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($assembly_search_details['OoscAssembly']['district']) ? $assembly_search_details['OoscAssembly']['district'] : 0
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
                        'value' => isset($assembly_search_details['OoscAssembly']['status']) ? $assembly_search_details['OoscAssembly']['status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "systems", "action" => "assemblyList")).'\')'));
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
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscAssembly.oa_assembly_name','title' => 'Assembly Name')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscAssembly.oa_id','title' => 'Assembly Id')); ?></th>
                                <th>District Name</th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscAssembly.oa_status','title' => 'Status')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscAssembly.oa_date_added','title' => 'Added On')); ?></th>
                                <th class='text-center'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $status_value = '';
                            $record_counter = $startRecord - 1;
                            if (isset($results) && count($results) > 0) {
                                foreach ($results as $result) {
                                    $record_counter++;
                                    $status = $result['OoscAssembly']['oa_status'];
                                    $status_value = $status== true?'Enabled':'Disabled';
                                    ?>

                                    <tr>
                                        <td><?php echo $record_counter; ?></td>
                                        <td><?php echo $result['OoscAssembly']['oa_assembly_name']; ?></td>
                                        <td><?php echo $result['OoscAssembly']['oa_id']; ?></td>
                                        <td><?php echo $result['OoscDistrict']['od_district_name']; ?></td>
                                        <td><span class="label<?php if($status === true) {echo ' bg-success';}else if($status ===false){ echo ' bg-danger';}?>"><?php echo $status_value; ?></span></td>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscAssembly']['oa_date_added'])); ?></td>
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
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'addAssembly', 'edit', $result['OoscAssembly']['oa_id'])); ?>"><i class="icon-pencil"></i> Edit</a></li>
                                                     <?php if ($status === true) {
                                                        ?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'status', 'assembly', $result['OoscAssembly']['oa_id'], 0)); ?>"><i class="icon-cross2"></i>Disable</a></li>
                                                    <?php } else {
                                                        ?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'status', 'assembly', $result['OoscAssembly']['oa_id'], 1)); ?>"><i class="icon-checkmark4"></i>Enable</a></li>
                                                        <?php
                                                    }
                                                    ?>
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
                                    <td colspan="7"><?php echo $norecord; ?></td>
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

