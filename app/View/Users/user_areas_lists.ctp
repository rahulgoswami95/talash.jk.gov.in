<?php
    echo $this->element('export');
?>
<form name="OoscUserArea" id="search_user_area" action="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'userAreasLists')); ?>" method="post">
<div class="alert alert-success fade in" id="excel_export_msg">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <strong>Success! </strong> <span></span>
</div>
<div class="alert alert-info fade in" id="excel_export_msg_status">
    <a href="#" class="close" data-dismiss="alert">×</a>
    <span></span>
</div>
<input type="hidden" name="excel_export_status_url" id="excel_export_status_url" value="<?php echo $this->Html->Url(array('controller' => 'Users', 'action' => 'excelExportStatus', 'usersareas')); ?>" />

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($user_area_search_details['OoscUserArea']['search_term']) ? $user_area_search_details['OoscUserArea']['search_term'] : ''));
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
                        'value' => isset($user_area_search_details['OoscUserArea']['district']) ? $user_area_search_details['OoscUserArea']['district'] : 0,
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
                        'value' => isset($user_area_search_details['OoscUserArea']['block']) ? $user_area_search_details['OoscUserArea']['block'] : 0,
                        'onchange' =>'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\',false,false,\'\')'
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
                        'value' => isset($user_area_search_details['OoscUserArea']['cluster']) ? $user_area_search_details['OoscUserArea']['cluster'] : 0,
                        'onchange' =>'get_panchayats_by_cluster(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByCluster")).'\', this.value, \'panchayat\', false, false, \'\', 0)',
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
                        'label' => 'Panchayat',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($user_area_search_details['OoscUserArea']['panchayat']) ? $user_area_search_details['OoscUserArea']['panchayat'] : 0,
                        'onchange' =>'get_villages_by_panchayat(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByPanchayat")).'\', this.value, \'village\', false, false, \'\', 0)',
                    )
                );
                ?>
            </div>
            
            <div class="col-md-2">
                <?php
                // Village
                $village_options = array('0'=>'All');
                if (isset($village_details)) {
                    foreach ($village_details as $village) {
                        $village_options[$village['OoscVillage']['ov_id']] = $village['OoscVillage']['ov_village_name'];
                    }
                }
                echo $this->Form->input('village', array(
                        'options' => $village_options,
                        'class'=>'form-control select',
                        'id' => 'village',
                        'label' => 'Village',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($user_area_search_details['OoscUserArea']['village']) ? $user_area_search_details['OoscUserArea']['village'] : 0,
                        'onchange' =>'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,false,\'\')',
                    )
                );
                ?>
            </div>
            
            <div class="col-md-2">
                <?php
                // Habitation
                $habitation_options = array('0'=>'All');
                if (isset($habitation_details)) {
                    foreach ($habitation_details as $habitation) {
                        $habitation_options[$habitation['OoscHabitation']['oh_id']] = $habitation['OoscHabitation']['oh_habitation_name'];
                    }
                }
                echo $this->Form->input('habitation', array(
                        'options' => $habitation_options,
                        'class'=>'form-control select',
                        'id' => 'habitation',
                        'label' => 'Tola',
                        'div' => array('class' => 'form-group'),
                        'value' => isset($user_area_search_details['OoscUserArea']['habitation']) ? $user_area_search_details['OoscUserArea']['habitation'] : 0
                    )
                );
                ?>
            </div>
            
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "users", "action" => "userAreasLists")).'\')'));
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
                                Name
                            </th>
                            <th>
                                District
                            </th>
                            <th>
                                Block
                            </th>
                            <th>
                                Cluster
                            </th>
                            <th>
                                Panchayat
                            </th>
                            <th>
                                Village
                            </th>
                            <th>
                                Tola
                            </th>
                            <th>School</th>
                            <th>
                                Date Added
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
                                $id = $result['OoscUserArea']['oua_id'];
                                $first_name = $result['OoscUser']['ou_user_first_name'];
                                $last_name = $result['OoscUser']['ou_user_last_name'];
                                $district = isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA';
                                $block = isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : 'NA';
                                $cluster = isset($result['OoscCluster']['oc_cluster_name']) && !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] : 'NA';
                                $panchayat = isset($result['OoscPanchayat']['op_panchayat_name']) && !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] : 'NA';
                                $village = isset($result['OoscVillage']['ov_village_name']) && !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : 'NA';
                                $habitation = isset($result['OoscHabitation']['oh_habitation_name']) && !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] : 'NA';
				//Added school the listing of user area module.
                                $school = isset($result['OoscDiseCode']['odc_school_name']) && !empty($result['OoscDiseCode']['odc_school_name']) ? $result['OoscDiseCode']['odc_school_name'] : 'NA';
                                $added_date = date("d-M-Y", strtotime($result['OoscUserArea']['oua_date_added']));
                                ?>
                        <tr>
                            <td><?php echo $record_counter;?></td>                                                    
                            <td><?php echo $first_name . ' ' . $last_name;?></td>
                            <td><?php echo $district;?></td> 
                            <td><?php echo $block;?></td>
                            <td><?php echo $cluster;?></td>
                            <td><?php echo $panchayat; ?></td>
                            <td><?php echo $village;?> </td>
                            <td><?php echo $habitation;?> </td>
                            <td><?php echo $school;//Added school the listing of user area module.?> </td>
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
                                            <li><a href="<?php echo $this->Html->Url(array('controller' => 'users', 'action' => 'addUserArea', 'edit', $id)); ?>"><i class="icon-pencil"></i> Edit Area</a></li>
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
