<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat">
			<div class="panel-body">
                <?php
                    echo $this->Form->create('PageLayout', array("id" => "add_new_layout", "url" => ""));
					echo $this->Form->input('component_url', array('type' => 'hidden', 'id' => 'component_url', 'value' => $this->Html->Url(array("controller" => "design", "action" => "getDashboardComponents"), true)));
                ?>
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        // Layout Title //
                        echo $this->Form->input(
                                'layout_name', 
                                array(
                                    'class' => 'form-control', 
                                    'id' => 'layout_name', 
                                    'label' => '<span class="text-semibold">Layout Title</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-requiredMin2Max255' => 'true', 
                                    'value' => isset($layoutDetails['PageLayout']['pl_layout_name']) ? $layoutDetails['PageLayout']['pl_layout_name'] : '',
                                    'placeholder' => 'Layout Title'
                                )
                            );
                        ?>
                    </div>
                    <div class="col-md-6">
                        <?php
						$level_options = array(1 => "Admin Level", 2 => "State Level", 3 => "District Level", 4 => "Block Level");
                        // Level //
                        echo $this->Form->input(
                                'level', 
                                array(
                                    'options' => $level_options, 
                                    'class' => 'form-control select', 
                                    'id' => 'level', 
                                    'label' => '<span class="text-semibold">Level</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-mandatory' => 'true', 
                                    'value' => isset($layoutDetails['PageLayout']['pl_level']) ? $layoutDetails['PageLayout']['pl_level'] : '',
                                    'empty' => 'Select Level'
                                )
                            );
                    ?> 
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="permissions" class="text-semibold">Page Layout</label>
                            <div class="panel panel-flat bt-xs bl-xs">
                                <div class="panel-body">
                                    <?php 
                                    if (isset($edit) && $edit) {
                                        if (isset($rowList) && !empty($rowList)) {
                                            foreach ($rowList as $key => $value) {
                                                if (isset($value) && !empty($value)) {
													$columnCount = count($value);
                                                    //Set column layout type
                                                    switch($columnCount) {
                                                        case 1:
                                                            $columnLayout = 'col-md-12';
                                                            break;
                                                        case 2:
                                                            $columnLayout = 'col-md-6';
                                                            break;
                                                        case 3:
                                                            $columnLayout = 'col-md-4';
                                                            break;
                                                        case 4:
                                                            $columnLayout = 'col-md-3';
                                                            break;
                                                        case 6:
                                                            $columnLayout = 'col-md-2';
                                                            break;
                                                        default:
                                                            $columnLayout = 'col-md-12';
                                                    }
                                                }
                                                ?>
                                    <div class="row" id="<?php echo $key; ?>">
                                        <input type="hidden" id="row_id_<?php echo $key; ?>" value="<?php echo $key; ?>" />
                                        <div class="col-md-12 form-group">
                                            <div class="panel bl-xs bt-xs">
                                                <div class="panel-header panel-white bb-none">
                                                    <h3 class="panel-title"></h3>
                                                    <div class="heading-elements">
                                                        <!--Column dropdown-->
                                                        <ul class="list-inline heading-text">
															<li>
																<input type="text" class="form-control" id="row_height_<?php echo $key; ?>" placeholder="Height (in px)" name="row_height[]" value="<?php echo $rowProperty[$key]['height']; ?>" onblur="updateRowHeight('<?php echo $key; ?>', this.value)" />
															</li>
                                                            <li class="layout-action">
                                                                <a href="javascript://" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                                    <span class="icon-arrow-down5" aria-hidden="true"></span>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-right">
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('1', '<?php echo $key; ?>');"><i class="icon-stack2"></i> 1-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('2', '<?php echo $key; ?>');"><i class="icon-stack2"></i> 2-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('3', '<?php echo $key; ?>');"><i class="icon-stack2"></i> 3-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('4', '<?php echo $key; ?>');"><i class="icon-stack2"></i> 4-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('6', '<?php echo $key; ?>');"><i class="icon-stack2"></i> 6-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="remove_row('<?php echo $key; ?>');"><i class="icon-stack2"></i> Remove Layout</a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="panel-body" style="height:<?php echo $rowProperty[$key]['height']; ?>px;">
                                                    <?php
                                                    if (isset($value) && !empty($value)) {
                                                        echo '<div class="row" style="height:100%;">';
                                                        for ($i = 0; $i < count($value); $i++) {
                                                            ?>
                                                            <div class="<?php echo $columnLayout; ?>" style="height:100%;">
                                                                <input type="hidden" id="column_id_<?php echo $value[$i]; ?>" value="<?php echo $value[$i]; ?>" data-row-id="<?php echo $key; ?>" />
                                                                <?php
                                                                for ($j = 0; $j < count($columnList[$value[$i]]); $j++) {
                                                                    ?>
                                                                    <input type="hidden" id="component_<?php echo $value[$i]; ?>" value="<?php echo $columnList[$value[$i]][$j]['key']; ?>" />
                                                                    
                                                                    <div class="panel bl-xs bt-xs" style="height:100%;">
                                                                        <div class="panel-header bb-none">
                                                                            <h3 class="panel-title" style="margin-right: 20px !important;"><?php echo $columnList[$value[$i]][$j]['name']; ?></h3>
                                                                            <?php echo $dashboardComponentshtml; ?>
                                                                        </div>
                                                                        <div class="panel-body">

                                                                        </div>
                                                                    </div>
                                                                <?php } ?>
                                                            </div>
                                                            <?php
                                                        }
                                                        echo '</div>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                <?php
                                            }
                                        }
                                    ?>
                                    <?php } else { ?>
                                    <!--default row-->
                                    <div class="row" id="default_row">
                                        <input type="hidden" id="default_row_id" value="<?php echo time(); ?>" />
                                        <div class="col-md-12 form-group">
                                            <div class="panel bl-xs bt-xs">
                                                <div class="panel-header panel-white bb-none">
                                                    <h3 class="panel-title"></h3>
                                                    <div class="heading-elements">
                                                        <!--Column dropdown-->
                                                        <ul class="list-inline heading-text">
															<li>
																<input type="text" class="form-control" id="default_row_height" placeholder="Height (in px)" name="row_height[]" onblur="updateRowHeight('default_row_id', this.value)" />
															</li>
                                                            <li class="layout-action">
                                                                <a href="javascript://" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                                    <span class="icon-arrow-down5" aria-hidden="true"></span>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-right">
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('1', 'default_row');"><i class="icon-stack2"></i> 1-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('2', 'default_row');"><i class="icon-stack2"></i> 2-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('3', 'default_row');"><i class="icon-stack2"></i> 3-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('4', 'default_row');"><i class="icon-stack2"></i> 4-Column Layout</a></li>
                                                                    <li style="width: 100%;"><a href="javascript://" onclick="set_columns('6', 'default_row');"><i class="icon-stack2"></i> 6-Column Layout</a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="panel-body">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--//default row-->
                                    <?php } ?>
                                    
                                    <!--Custom Rows-->
                                    <div id="custom_rows">
                                        
                                    </div>
                                    <!--//Custom Rows-->
                                    
                                    <div class="row text-center">
                                    <?php
                                        echo $this->Form->button('Add Row', array('div' => array('class'=>'form-group text-center mt-lg'),'class' => 'btn btn-default', 'type' => 'button', 'onclick' => 'set_rows(\'custom_rows\');'));
                                    ?>
                                    </div>
                                </div>
                            </div>
                        </div>                                       
                        <?php
                            echo $this->Form->input('submit_url', array('type' => 'hidden', 'id' => 'submit_url', 'value' => $this->here));
                        ?>
                        <div class="row text-center">
                            <?php
                            echo $this->Form->button('Submit', array('div' => array('class'=>'form-group text-center mt-lg'),'class' => 'btn btn-primary', 'type' => 'button', 'onclick' => 'submit_page_layout();'));
                            ?>
                        </div>
                        <?php
                            echo $this->Form->end();
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>