<?php 
    echo $this->element('export');
?>
<form name="OoscDiseCode" id="search_disecode" action="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'diseCodeList')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'disecodes')); ?>" />
<div class="row min-height-400">
<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($disecode_search_details['OoscDiseCode']['search_term']) ? $disecode_search_details['OoscDiseCode']['search_term'] : ''));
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
                        'value' => isset($disecode_search_details['OoscDiseCode']['district']) ? $disecode_search_details['OoscDiseCode']['district'] : 0,
                        'onchange' => 'get_assemblies_by_district_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getAssembliesByDistrictThroughDisecodes")).'\', this.value, \'assembly\', false, true, \'\', 0); 
                            get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\',false,true,\'\');
                            get_cdblocks_by_district_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getCDBlocksByDistrictThroughDisecodes")).'\', this.value, \'cdblock\', false, true, \'\', 0); ',
                    )
                );
                ?>
            </div>
            <?php } ?>
            <div class="col-md-2">
                <?php
                // Assembly
                $assembly_options = array('0'=>'All');
                if (isset($assembly_details) && !empty($assembly_details)) {
                    foreach ($assembly_details as $assembly) {
                        $assembly_options[$assembly['OoscAssembly']['oa_id']] = $assembly['OoscAssembly']['oa_assembly_name'];
                    }
                }
                echo $this->Form->input('assembly', array(
                        'options' => $assembly_options,
                        'class'=>'form-control select',
                        'id' => 'assembly',
                        'label' => 'Assembly',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($disecode_search_details['OoscDiseCode']['assembly']) ? $disecode_search_details['OoscDiseCode']['assembly'] : 0,
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // CDBlock
                $cdblock_options = array('0'=>'All');
                if (isset($cdblock_details)) {
                    foreach ($cdblock_details as $cdblock) {
                        $cdblock_options[$cdblock['OoscCdblock']['ocb_id']] = $cdblock['OoscCdblock']['ocb_cdblock_name'];
                    }
                }
                echo $this->Form->input('cdblock', array(
                        'options' => $cdblock_options,
                        'class'=>'form-control select',
                        'id' => 'cdblock',
                        'label' => 'CDBlock',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($disecode_search_details['OoscDiseCode']['cdblock']) ? $disecode_search_details['OoscDiseCode']['cdblock'] : 0,
                    )
                );
                //print_r($cdblock_details);die;
                ?>
            </div>
            
            <div class="col-md-2">
                <?php
                // Block
                $block_options = array('0'=>'All');
                if (isset($block_details) && is_array($block_details)) {
                    foreach ($block_details as $block) {
                        $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                    }
                }
                echo $this->Form->input('block', array(
                        'options' => $block_options,
                        'class'=>'form-control select',
                        'id' => 'block',
                        'label' => 'Zone',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($disecode_search_details['OoscDiseCode']['block']) ? $disecode_search_details['OoscDiseCode']['block'] : 0,
                        'onchange' =>'get_clusters_by_block_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getClustersByBlockThroughDisecodes")).'\', this.value, \'cluster\', false, true, \'\', 0);
                            get_panchayats_by_block_through_disecodes(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByBlockThroughDisecodes")).'\', this.value, \'panchayat\', false, true, \'\', 0);
                            get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\', false, true, \'\', 0);
                        ',
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Cluster
                $cluster_options = array('0'=>'All');
                if (isset($cluster_details) && is_array($cluster_details)) {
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
                        'value' => isset($disecode_search_details['OoscDiseCode']['cluster']) ? $disecode_search_details['OoscDiseCode']['cluster'] : 0,
                    )
                );
                ?>
            </div>
            <div class="col-md-2">
                <?php
                // Panchayat
                $panchayat_options = array('0'=>'All');
                if (isset($panchayat_details)) {
                    foreach ($panchayat_details as $panchayat) {
                        $panchayat_options[$panchayat['OoscPanchayat']['op_id']] = $panchayat['OoscPanchayat']['op_panchayat_name'];
                    }
                }
                echo $this->Form->input('panchayat', array(
                        'options' => $panchayat_options,
                        'class'=>'form-control select',
                        'id' => 'panchayat',
                        'label' => 'Panchayat/Municipal',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($disecode_search_details['OoscDiseCode']['panchayat']) ? $disecode_search_details['OoscDiseCode']['panchayat'] : 0
                    )
                );
                ?>
            </div>
            <!--<div class="col-md-2">-->
                <?php
                // Village
                /*$village_options = array('0'=>'All');
                if (isset($village_details)) {
                    foreach ($village_details as $village) {
                        $village_options[$village['OoscVillage']['ov_id']] = $village['OoscVillage']['ov_village_name'];
                    }
                }
                echo $this->Form->input('village', array(
                        'options' => $village_options,
                        'class'=>'form-control select',
                        'id' => 'village',
                        'label' => 'Village/Ward',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($disecode_search_details['OoscDiseCode']['village']) ? $disecode_search_details['OoscDiseCode']['village'] : 0,
                    )
                );*/
                ?>
            <!--</div>-->
            <div class="col-md-2">
                <?php
                //Urban and Rural Status
                $rural_urban_status_options = array('0' => 'All', '1' => 'Rural', '2' => 'Urban');
                echo $this->Form->input('rural_urban_status', array(
                        'options' => $rural_urban_status_options,
                        'class'=>'form-control select',
                        'id' => 'rural_urban_status',
                        'label' => 'Rural/Urban Status',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($disecode_search_details['OoscDiseCode']['rural_urban_status']) ? $disecode_search_details['OoscDiseCode']['rural_urban_status'] : 0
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
                        'value' => isset($disecode_search_details['OoscDiseCode']['status']) ? $disecode_search_details['OoscDiseCode']['status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "systems", "action" => "diseCodeList")).'\')'));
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
                                <th>DISE Code</th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscDiseCode.odc_school_name','title' => 'School Name')); ?></th>
                                <!--<th>Village/Ward</th>-->
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscPanchayat.op_panchayat_name','title' => 'Panchayat/Municipal')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscCluster.oc_cluster_name','title' => 'Cluster')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscBlock.ob_block_name','title' => 'Zone')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscCdblock.ocb_cdblock_name','title' => 'CDBlock')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscAssembly.oa_assembly_name','title' => 'Assembly')); ?></th>
                                <th>District</th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscDiseCode.odc_status','title' => 'Rural/Urban')); ?></th>
                                <th>Is School a Special Training Center?</th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscDiseCode.odc_status','title' => 'Status')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'OoscDiseCode.odc_date_added','title' => 'Added/Updated On')); ?></th>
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
                                    $status = $result['OoscDiseCode']['odc_status'];
                                    $status_value = $status== true?'Enabled':'Disabled';
                                    
                                    $rural_urban_status = $result['OoscDiseCode']['odc_rural_urban_status'];
                                    $rural_urban_status_value = $rural_urban_status == '2'?'Urban':'Rural';
                                    ?>

                                    <tr>
                                        <td><?php echo $record_counter; ?></td>
                                        <td><?php echo $result['OoscDiseCode']['odc_dise_code']; ?></td>
                                        <td><?php echo $result['OoscDiseCode']['odc_school_name']; ?></td>
                                        <!--<td><?php echo $result[0]['all_villages']; ?> </td>-->
                                        <td><?php echo (isset($result['OoscPanchayat']['op_panchayat_name']) && $result['OoscPanchayat']['op_panchayat_name'] != '' ? $result['OoscPanchayat']['op_panchayat_name'] : 'N/A'); ?> </td>
                                        <td><?php echo (isset($result['OoscCluster']['oc_cluster_name']) && $result['OoscCluster']['oc_cluster_name'] != '' ? $result['OoscCluster']['oc_cluster_name'] : 'N/A'); ?> </td>
                                        <td><?php echo $result['OoscBlock']['ob_block_name']; ?> </td>
                                        <td><?php echo isset($result['OoscCdblock']['ocb_cdblock_name']) && $result['OoscCdblock']['ocb_cdblock_name'] != '' ? $result['OoscCdblock']['ocb_cdblock_name'] : 'N/A'; ?> </td>
                                        <td><?php echo (isset($result['OoscAssembly']['oa_assembly_name']) && $result['OoscAssembly']['oa_assembly_name'] != '' ? $result['OoscAssembly']['oa_assembly_name'] : 'N/A'); ?> </td>
                                        <td><?php echo $result['OoscDistrict']['od_district_name']; ?></td>
                                        <td><?php echo $rural_urban_status_value; ?></td>
                                        <td><?php echo !empty($dropdownContentList[$result['OoscDiseCode']['odc_school_special_training_center']]) ? $dropdownContentList[$result['OoscDiseCode']['odc_school_special_training_center']] : 'NA'; ?></td>
                                        <td><span class="label<?php if($status === true) {echo ' bg-success';}else if($status ===false){ echo ' bg-danger';}?>"><?php echo $status_value; ?></span></td>
                                        <td><?php echo date("d-M-Y", strtotime($result['OoscDiseCode']['odc_date_updated'])); ?></td>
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
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'addDiseCode', 'edit', $result['OoscDiseCode']['odc_id'])); ?>"><i class="icon-pencil"></i> Edit</a></li>
                                                     <?php if ($status === true) {
                                                        ?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'status', 'disecode', $result['OoscDiseCode']['odc_id'], 0)); ?>"><i class="icon-cross2"></i>Disable</a></li>
                                                    <?php } else {
                                                        ?>
                                                        <li><a href="<?php echo $this->Html->url(array('controller' => 'systems', 'action' => 'status', 'disecode', $result['OoscDiseCode']['odc_id'], 1)); ?>"><i class="icon-checkmark4"></i>Enable</a></li>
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
</div>
</form>

