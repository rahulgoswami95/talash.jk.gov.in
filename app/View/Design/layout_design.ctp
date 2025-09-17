<form name="OoscDesign" id="search_design" action="<?php echo $this->Html->url(array('controller' => 'design', 'action' => 'layoutDesign')); ?>" method="post">

<div class="panel panel-flat">
    <div class="container-fluid mt-20">
        <div class="row">
            <div class="col-md-2">
                <?php
                //Search Term
                echo $this->Form->input("search_term", array('class'=>'form-control','label' => 'Search','div' => array('class' => 'form-group'),'value' => isset($design_search_details['PageLayout']['search_term']) ? $design_search_details['PageLayout']['search_term'] : ''));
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
                        'value' => isset($design_search_details['PageLayout']['status']) ? $design_search_details['PageLayout']['status'] : 0
                    )
                );
                ?>
            </div>
            <div class="col-md-2 mt-20">
                <?php 
                echo $this->Form->button('Reset', array('type' => 'button','class'=>'btn btn-primary','name' =>"reset",'value' =>'1', 'onclick' => 'reset_filter(\''.$this->Html->url(array("controller" => "design", "action" => "layoutDesign")).'\')'));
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
                                <th><?php echo $this->element('pagination_sort',array('field'=>'PageLayout.pl_layout_name','title' => 'Layout Name')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'PageLayout.pl_level','title' => 'Level')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'PageLayout.pl_status','title' => 'Status')); ?></th>
                                <th><?php echo $this->element('pagination_sort',array('field'=>'PageLayout.pl_date_updated','title' => 'Added/Updated On')); ?></th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $record_counter = $startRecord - 1;
                            $status_value = '';
                            if(isset($results) && count($results)>0){
                            foreach($results as $result){
								$record_counter++;
								$status = $result['PageLayout']['pl_status'];
								$status_value = $status== true?'Enabled':'Disabled';
								$level = '';
								switch($result['PageLayout']['pl_level']) {
									case 1:
										$level = 'Admin Level';
										break;
									case 2:
										$level = 'State Level';
										break;
									case 3:
										$level = 'District Level';
										break;
									case 4:
										$level = 'Block Level';
										break;
								}
                            ?>
                            <tr>
                                <td><?php echo $record_counter; ?></td>
                                <td><?php echo $result['PageLayout']['pl_layout_name']; ?> </td>
                                <td><?php echo $level; ?> </td>
                                <td><span class="label<?php if($status === true) {echo ' bg-success';}else if($status ===false){ echo ' bg-danger';}?>"><?php echo $status_value; ?></span></td>
                                <td><?php echo date("d-M-Y", strtotime($result['PageLayout']['pl_date_updated'])); ?></td>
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
                                                <li>
                                                    <a href="<?php echo $this->Html->Url(array('controller' => 'design', 'action' => 'addNewLayout', 'edit', $result['PageLayout']['pl_id'])); ?>"><i class="icon-pencil"></i> Edit</a>
                                                </li>
                                                <?php if ($status === true) {
                                                    ?>
                                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'design', 'action' => 'status', 'layout', $result['PageLayout']['pl_id'], 0)); ?>"><i class="icon-cross2"></i>Disable</a></li>
                                                <?php } else {
                                                    ?>
                                                    <li><a href="<?php echo $this->Html->url(array('controller' => 'design', 'action' => 'status', 'layout', $result['PageLayout']['pl_id'], 1)); ?>"><i class="icon-checkmark4"></i>Enable</a></li>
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
                            }else {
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