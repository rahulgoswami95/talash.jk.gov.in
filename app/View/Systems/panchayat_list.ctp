<?php
    echo $this->element('export');
?>
<form name="OoscPanchayat" id="search_panchayat" action="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'panchayatList')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'panchayats')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($panchayat_search_details['OoscPanchayat']['search_term']) ? $panchayat_search_details['OoscPanchayat']['search_term'] : ''));
                ?>
            </div>
            <?php if (isset($show_district_filter) && $show_district_filter) { ?>
            <div class="col-md-2">
                <?php
                // District
                $district_options = array('0'=>'All');
                if (isset($district_details)) {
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
                        'value' => isset($panchayat_search_details['OoscPanchayat']['district']) ? $panchayat_search_details['OoscPanchayat']['district'] : 0,
                        'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, true, \'\', 0)',
                    )
                );
                ?>
            </div>
            <?php } ?>
            <div class="col-md-2">
                <?php
                // Block
                $block_options = array('0'=>'All');
                if (isset($block_details)) {
                    foreach ($block_details as $block) {
                        $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                    }
                }
                echo $this->Form->input('block', array(
                        'options' => $block_options,
                        'class'=>'form-control select',
                        'id' => 'block',
                        'label' => 'Block',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($panchayat_search_details['OoscPanchayat']['block']) ? $panchayat_search_details['OoscPanchayat']['block'] : 0,
                        'onchange' => 'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\', false, true, \'\', 0)',
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Cluster
                $cluster_options = array('0'=>'All');
                if (isset($cluster_details)) {
                    foreach ($cluster_details as $cluster) {
                        $cluster_options[$cluster['OoscCluster']['oc_id']] = $cluster['OoscCluster']['oc_cluster_name'];
                    }
                }
                echo $this->Form->input('cluster', array(
                        'options' => $cluster_options,
                        'class'=>'form-control select',
                        'id' => 'cluster',
                        'label' => 'Cluster',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($panchayat_search_details['OoscPanchayat']['cluster']) ? $panchayat_search_details['OoscPanchayat']['cluster'] : 0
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
                        'value' => isset($panchayat_search_details['OoscPanchayat']['status']) ? $panchayat_search_details['OoscPanchayat']['status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "systems", "action" => "panchayatList")).'\')'));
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
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscPanchayat.op_panchayat_name','title' => 'Panchayat Name')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscPanchayat.op_id','title' => 'Panchayat Id')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscCluster.oc_cluster_name','title' => 'Cluster')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscBlock.ob_block_name','title' => 'Block')); ?></th>
                                <th>District</th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscPanchayat.op_status','title' => 'Status')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscPanchayat.op_date_added','title' => 'Added On')); ?></th>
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
                                    $status = $result['OoscPanchayat']['op_status'];
                                    $status_value = $status== true?'Enabled':'Disabled';
                                    ?>

                                    <tr>
                                        <td><?php echo $record_counter; ?></td>
                                        <td><?php echo $result['OoscPanchayat']['op_panchayat_name']; ?></td>
                                        <td><?php echo $result['OoscPanchayat']['op_id']; ?></td>
                                        <td><?php echo $result['OoscCluster']['oc_cluster_name']; ?> </td> 
                                        <td><?php echo $result['OoscBlock']['ob_block_name']; ?> </td> 
                                        <td><?php echo $result['OoscDistrict']['od_district_name']; ?></td>
                                        <td><span class="label<?php if($status === true) {echo ' bg-success';}else if($status ===false){ echo ' bg-danger';}?>"><?php echo $status_value; ?></span></td>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscPanchayat']['op_date_added'])); ?></td>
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
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'addPanchayat', 'edit', $result['OoscPanchayat']['op_id'])); ?>"><i class="icon-pencil"></i> Edit</a></li>
                                                     <?php if ($status === true) {
                                                        ?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'status', 'panchayat', $result['OoscPanchayat']['op_id'], 0)); ?>"><i class="icon-cross2"></i>Disable</a></li>
                                                    <?php } else {
                                                        ?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'status', 'panchayat', $result['OoscPanchayat']['op_id'], 1)); ?>"><i class="icon-checkmark4"></i>Enable</a></li>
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

