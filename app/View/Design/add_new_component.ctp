<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat">
			<div class="panel-body">
                <?php
                    echo $this->Form->create('PageComponent', array("id" => "add_new_component", "url" => ""));
                ?>
                <div class="row">
                    <div class="col-md-4">
                        <?php
                        // Layout Title //
                        echo $this->Form->input(
                                'component_title', 
                                array(
                                    'class' => 'form-control', 
                                    'id' => 'component_title', 
                                    'label' => '<span class="text-semibold">Component Title</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-requiredMin2Max255' => 'true', 
                                    'value' => isset($componentDetails['PageComponent']['pc_component_title']) ? $componentDetails['PageComponent']['pc_component_title'] : '',
                                    'placeholder' => 'Component Title'
                                )
                            );
                        ?>
                    </div>
                    <div class="col-md-4">
                        <?php
						$type_options = Configure::read('PAGE_COMPONENT_TYPES');
                        // Level //
                        echo $this->Form->input(
                                'type', 
                                array(
                                    'options' => $type_options, 
                                    'class' => 'form-control select', 
                                    'id' => 'type', 
                                    'label' => '<span class="text-semibold">Component Type</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-mandatory' => 'true', 
                                    'value' => isset($componentDetails['PageComponent']['pc_type']) ? $componentDetails['PageComponent']['pc_type'] : '',
                                    'empty' => 'Select Type',
									'onchange' => 'switch_component_options(this.value)'
                                )
                            );
                    ?> 
                    </div>
					<div class="col-md-4" id="stats_option" <?php if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') { ?>style="display: block;"<?php }?>>
                        <?php
						$stats_options = Configure::read('PAGE_COMPONENT_STATS_OPTIONS');
                        // stats_options //
                        echo $this->Form->input(
                                'stats_options', 
                                array(
                                    'options' => $stats_options, 
                                    'class' => 'form-control select', 
                                    'id' => 'stats_options', 
                                    'label' => '<span class="text-semibold">Statistics Option</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-mandatory' => 'true', 
                                    'value' => !empty($componentSettings['stats_type']) ? $componentSettings['stats_type'] : '',
                                    'empty' => 'Select Statistics Option'
                                )
                            );
                    ?> 
                    </div>
					<div class="col-md-4" id="stats_icon" <?php if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') { ?>style="display: block;"<?php }?>>
                        <?php
						$stats_icons = Configure::read('PAGE_COMPONENT_STATS_ICONS');
                        // stats_icons //
                        echo $this->Form->input(
                                'stats_icons', 
                                array(
                                    'options' => $stats_icons, 
                                    'class' => 'form-control select', 
                                    'id' => 'stats_icons', 
                                    'label' => '<span class="text-semibold">Statistics Icon</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-mandatory' => 'true', 
                                    'value' => !empty($componentSettings['stats_icon']) ? $componentSettings['stats_icon'] : '',
                                    'empty' => 'Select Statistics Icon'
                                )
                            );
                    ?> 
                    </div>
					<div class="col-md-4" id="stats_color" <?php if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') { ?>style="display: block;"<?php }?>>
						<label for="stats_colors"><span class="text-semibold">Statistics Color</span><span class="text-danger"> *</span></label>
						<?php
						// Color Picker //
						echo $this->Form->input(
							'stats_colors', 
							array(
								'class' => 'form-control colorpicker-pattern-input', 
								'id' => 'stats_colors', 
								'label' => false, 
								'div' => array('class' => 'form-group'), 
								'data-rule-requiredMin2Max255' => 'true', 
								'value' => !empty($componentSettings['stats_color']) ? $componentSettings['stats_color'] : Configure::read('PAGE_COMPONENT_DEFAULT_COLOR'),
								'placeholder' => 'Color',
								'data-preferred-format' => 'hex'
							)
						);
					?> 
					</div>
					<div class="col-md-4" id="component_group_option" <?php if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') { ?>style="display: none;"<?php }?>>
                        <?php
						$for_options = Configure::read('PAGE_COMPONENT_GROUPS');
                        // component_for //
                        echo $this->Form->input(
                                'component_for', 
                                array(
                                    'options' => $for_options, 
                                    'class' => 'form-control select', 
                                    'id' => 'component_for', 
                                    'label' => '<span class="text-semibold">Component Group</span><span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-mandatory' => 'true', 
                                    'value' => isset($componentDetails['PageComponent']['pc_component_for']) ? $componentDetails['PageComponent']['pc_component_for'] : '',
                                    'empty' => 'Select Component For',
									'onchange' => 'switch_column_options(this.value)'
                                )
                            );
                    ?> 
                    </div>
                </div>
                
                <div class="row" id="settings_row" <?php if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') { ?>style="display: none;"<?php }?>>
                    <div class="col-md-12 mt-20">
                        <div class="form-group">
                            <label class="text-semibold">Component Settings</label>
						</div>
					</div>
				</div>
				
				<div class="row" id="settings_options" <?php if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') { ?>style="display: none;"<?php }?>>
                    <div class="col-md-4">
                        <div class="form-group">
							<div class="row">
								<div class="col-md-12">
									<?php
									$chart_type_options = Configure::read('PAGE_COMPONENT_CHART_OPTIONS');
									// Level //
									echo $this->Form->input(
											'chart_type', 
											array(
												'options' => $chart_type_options, 
												'class' => 'form-control select', 
												'id' => 'chart_type', 
												'label' => '<span class="text-semibold">Chart Type</span><span class="text-danger"> *</span>', 
												'div' => array('class' => 'form-group'), 
												'data-rule-mandatory' => 'true', 
												'value' => !empty($componentSettings['graph_type']) ? $componentSettings['graph_type'] : '',
												'empty' => 'Select Chart Type',
												'onchange' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'
											)
										);
								?> 
								</div>
							</div>
							<div class="row" id="settings_options_xaxis" <?php if (isset($componentDetails['PageComponent']['pc_component_for']) && $componentDetails['PageComponent']['pc_component_for'] == '2') { ?>style="display: none;"<?php } else if (isset($componentDetails['PageComponent']['pc_component_for']) && $componentDetails['PageComponent']['pc_component_for'] == '2') { ?>style="display: none;"<?php }?>>
								<div class="col-md-12">
									<?php
									$xaxis_column = Configure::read('PAGE_COMPONENT_CHART_COLUMNS');
									// XAxis Column //
									echo $this->Form->input(
											'xaxis_column', 
											array(
												'options' => $xaxis_column, 
												'class' => 'form-control select', 
												'id' => 'xaxis_column', 
												'label' => '<span class="text-semibold">X-Axis Column</span><span class="text-danger"> *</span>', 
												'div' => array('class' => 'form-group'), 
												'data-rule-mandatory' => 'true', 
												'value' => !empty($componentSettings['x_axis_column']) ? $componentSettings['x_axis_column'] : '',
												'empty' => 'Select X-Axis Column',
												'onchange' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'
											)
										);
								?> 
								</div>
							</div>
							<div class="row" id="settings_options_xaxis_children" <?php if (isset($componentDetails['PageComponent']['pc_component_for']) && $componentDetails['PageComponent']['pc_component_for'] == '2') { ?>style="display: block;"<?php }?>>
								<div class="col-md-12">
									<?php
									$xaxis_column = Configure::read('PAGE_COMPONENT_CHART_COLUMNS_CHILDREN');
									// XAxis Column //
									echo $this->Form->input(
											'xaxis_column_children', 
											array(
												'options' => $xaxis_column, 
												'class' => 'form-control select', 
												'id' => 'xaxis_column_children', 
												'label' => '<span class="text-semibold">X-Axis Column</span><span class="text-danger"> *</span>', 
												'div' => array('class' => 'form-group'), 
												'data-rule-mandatory' => 'true', 
												'value' => !empty($componentSettings['x_axis_column']) ? $componentSettings['x_axis_column'] : '',
												'empty' => 'Select X-Axis Column',
												'onchange' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'
											)
										);
								?> 
								</div>
							</div>
							<div class="row" id="settings_options_yaxis" <?php if (isset($componentSettings['graph_type']) && $componentSettings['graph_type'] == 'pie') { ?>style="display: none;"<?php } else if (isset($componentDetails['PageComponent']['pc_component_for']) && $componentDetails['PageComponent']['pc_component_for'] == '2') { ?>style="display: none;"<?php }?>>
								<div class="col-md-12">
									<?php
									$yaxis_column = Configure::read('PAGE_COMPONENT_CHART_COLUMNS');
									// YAxis Column //
									echo $this->Form->input(
											'yaxis_column', 
											array(
												'options' => $yaxis_column, 
												'class' => 'form-control select', 
												'id' => 'yaxis_column', 
												'label' => '<span class="text-semibold">Y-Axis Column</span>', 
												'div' => array('class' => 'form-group'), 
												'data-rule-mandatory' => 'false', 
												'value' => !empty($componentSettings['y_axis_column']) ? $componentSettings['y_axis_column'] : '',
												'empty' => 'Select Y-Axis Column',
												'onchange' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'
											)
										);
								?> 
								</div>
							</div>
							<div class="row" id="settings_options_yaxis_children" <?php if (isset($componentDetails['PageComponent']['pc_component_for']) && $componentDetails['PageComponent']['pc_component_for'] == '2') { ?>style="display: block;"<?php }?>>
								<div class="col-md-12">
									<?php
									$yaxis_column = Configure::read('PAGE_COMPONENT_CHART_COLUMNS_CHILDREN');
									// YAxis Column //
									echo $this->Form->input(
											'yaxis_column_children', 
											array(
												'options' => $yaxis_column, 
												'class' => 'form-control select', 
												'id' => 'yaxis_column_children', 
												'label' => '<span class="text-semibold">Y-Axis Column</span>', 
												'div' => array('class' => 'form-group'), 
												'data-rule-mandatory' => 'false', 
												'value' => !empty($componentSettings['y_axis_column']) ? $componentSettings['y_axis_column'] : '',
												'empty' => 'Select Y-Axis Column',
												'onchange' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'
											)
										);
								?> 
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<?php
									$operation_type = Configure::read('PAGE_COMPONENT_OPERATION_TYPES');
									// Operation Type //
									echo $this->Form->input(
											'operation_type', 
											array(
												'options' => $operation_type, 
												'class' => 'form-control select', 
												'id' => 'operation_type', 
												'label' => '<span class="text-semibold">Operation Type</span><span class="text-danger"> *</span>', 
												'div' => array('class' => 'form-group'), 
												'data-rule-mandatory' => 'true', 
												'value' => !empty($componentSettings['operation_type']) ? $componentSettings['operation_type'] : '',
												'empty' => 'Select Operation Type',
												'onchange' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'
											)
										);
								?> 
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<label for="component_color"><span class="text-semibold">Color</span><span class="text-danger"> *</span><br>(This field does not have any impact for now.)</label>
									<?php
									// Color Picker //
									echo $this->Form->input(
										'component_color', 
										array(
											'class' => 'form-control colorpicker-flat-input', 
											'id' => 'component_color', 
											'label' => false, 
											'div' => array('class' => 'form-group'), 
											'data-rule-requiredMin2Max255' => 'true', 
											'value' => !empty($componentSettings['color']) ? $componentSettings['color'] : Configure::read('PAGE_COMPONENT_DEFAULT_COLOR'),
											'placeholder' => 'Color',
											'data-preferred-format' => 'hex'
										)
									);
								?> 
								</div>
							</div>
                        </div>
                    </div>
					<div class="col-md-8" id="component_preview">
						
					</div>
                </div>
				<div class="row text-center mt-20">
					<?php
					if (isset($componentDetails['PageComponent']['pc_type']) && $componentDetails['PageComponent']['pc_type'] == '2') {
						echo $this->Form->button('Show Preview', array('type' => 'button','class'=>'btn btn-default mr-10','name' =>"preview",'id' =>"preview_btn",'value' => '1', 'onclick' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')', 'style' => 'display: none;'));
					} else {
						echo $this->Form->button('Show Preview', array('type' => 'button','class'=>'btn btn-default mr-10','name' =>"preview",'id' =>"preview_btn",'value' => '1', 'onclick' => 'show_component_preview(\''.$this->Html->url(array("controller" => "page", "action" => "showComponentPreview")).'\', \''.Configure::read('SITE_URL').'\')'));
					}
					// Submit Button
					echo $this->Form->button(
							'Submit', array('name'=>'submit','div' => array('class' => 'form-group text-center mt-lg'), 'class' => 'btn btn-primary','value'=>'Submit')
					);
					?>
				</div>
				<?php
					echo $this->Form->end();
				?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(function(){
	show_component_preview('<?php echo $this->Html->url(array("controller" => "page", "action" => "showComponentPreview")); ?>', '<?php echo Configure::read('SITE_URL'); ?>');
});
</script>