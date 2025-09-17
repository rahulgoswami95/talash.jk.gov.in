<div class="row">
        <div class="col-sm-12 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
             <div class="wrapper_bottom">
							<div class="div_bottom">
								<table class="table datatable-basic table-bordered table-striped table-responsive">
									<thead>
										<tr>
											<th>S.No.</th>
											<th>Indicators</th>
											<th>Actions</th>
										</tr>
									</thead>
									<tbody>
									<?php foreach($summaryIndicators as $key => $indicators){ ?>
									<tr>
									<td><?php echo $key; ?></td>
									<td></td>
									<td></td>
									</tr>
										<?php foreach($indicators as $serial => $value) { ?>
									<tr>
											
											<td><?php echo $serial+1; ?></td>
											<td><?php echo $value; ?></td>
											<td>
											<?php
											echo $this->Html->link(
												'View',
												'summaryIndicator/'.str_replace(' ','+',$value).'/'.$key.'/'.$serial
											);

											?>
											</td>
											
										</tr>
											<?php } } ?>
									</tbody>
								</table>
							</div>
						</div>
                </div>
            </div>
        </div>
    </div>
</div>