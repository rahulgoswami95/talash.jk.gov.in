<div class="row">
    <div class="col-md-12">
        <h2 class="panel-title text-center">List of Out - of School Children</h2><br>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <form name="OoscChildrenTempDetail" id="search_children" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'listDashboard')); ?>" method="post">
            <div class="panel panel-flat border-top-success">
                <div class="panel-body">
                    <div class="row mb-10">
                        <div class="col-md-2">
                            <?php
                            //Search Term
                            echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($children_search_details['OoscChildrenTempDetail']['search_term']) ? $children_search_details['OoscChildrenTempDetail']['search_term'] : ''));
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
                                    'value' => isset($children_search_details['OoscChildrenTempDetail']['district']) ? $children_search_details['OoscChildrenTempDetail']['district'] : 0,
                                    'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, true, \'\', 0)',
                                )
                            );
                            ?>
                        </div>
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
                                    'value' => isset($children_search_details['OoscChildrenTempDetail']['block']) ? $children_search_details['OoscChildrenTempDetail']['block'] : 0,
                                    'onchange' =>'get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\',false,false,\'\')',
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
                                    'value' => isset($children_search_details['OoscChildrenTempDetail']['village']) ? $children_search_details['OoscChildrenTempDetail']['village'] : 0
                                )
                            );
                            ?>
                        </div>
                        <div class="col-md-2">
                            <label for="gender">Gender</label>
                            <select name="gender" class="form-control select">
                                <option value="">Gender</option>
                                <option value="1" <?php if (isset($children_search_details['OoscChildrenTempDetail']['gender']) && $children_search_details['OoscChildrenTempDetail']['gender'] == '1') { echo 'selected'; } ?>>Male</option>
                                <option value="2" <?php if (isset($children_search_details['OoscChildrenTempDetail']['gender']) && $children_search_details['OoscChildrenTempDetail']['gender'] == '2') { echo 'selected'; } ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="age_group">Age Group</label>
                            <select name="age_group" class="form-control select">
                                <option value="">Age Group</option>
                                <option value="1" <?php if (isset($children_search_details['OoscChildrenTempDetail']['age_group']) && $children_search_details['OoscChildrenTempDetail']['age_group'] == '1') { echo 'selected'; } ?>>6-13 Years</option>
                                <option value="2" <?php if (isset($children_search_details['OoscChildrenTempDetail']['age_group']) && $children_search_details['OoscChildrenTempDetail']['age_group'] == '2') { echo 'selected'; } ?>>14-18 Years</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-10 text-center">
                        <div class="col-md-2 col-md-offset-5">
                            <?php 
                            echo $this->Form->button('Reset', array('type' => 'submit','class'=>'btn btn-primary','name' =>"reset",'value' =>'1'));
                            echo $this->Form->button('Filter', array('type' => 'submit','class'=>'btn btn-success ml-10','name' =>"filter",'value' => '1'));
                            ?>
                        </div>
                    </div>
                    <div class="table-responsive">
                    <?php echo $this->element('table_list_counter'); ?>
                        <table class="table datatable-basic table-bordered table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Name of Child</th>
                                    <th>Name of Father</th>
                                    <th>Gender</th>
                                    <th>District</th>
                                    <th>Village</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $record_counter = $startRecord - 1;
                                if (isset($results) && !empty($results)) {
                                    foreach($results as $result) {
                                       $record_counter++;
                                       $gender = $result['OoscChildrenTempDetail']['ocd_gender'];
                                    ?>
                                <tr>
                                    <td><?php echo $record_counter; ?></td>
                                    <td><?php echo $result['OoscChildrenTempDetail']['ocd_child_name']; ?></td>
                                    <td><?php echo $result['OoscChildrenTempDetail']['ocd_father_name']; ?></td>
                                    <td><?php if ($gender == '1') { ?><span class="label label-primary">Male</span><?php } else { ?><span class="label label-danger">Female</span><?php } ?></td>
                                    <td><?php echo $result['OoscDistrict']['od_district_name']; ?></td>
                                    <td><?php echo $result['OoscVillage']['ov_village_name']; ?></td>
                                    <td><?php echo date("d-M-Y", strtotime($result['OoscHouseholdTempDetail']['ohd_survey_date'])); ?></td>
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
                    <?php echo $this->element('table_paginator'); ?>
                </div>
            </div>
        </form>
    </div>
</div>