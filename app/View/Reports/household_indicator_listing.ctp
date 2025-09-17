<div class="row">
        <div class="col-sm-12  min-height-400">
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
									<?php foreach($householdIndicators as $key => $indicators){ ?>
									<tr>
									
											<td><?php echo $key+1; ?></td>
											<td><?php echo $indicators; ?></td>
											<td>
											<?php
											echo $this->Html->link(
												'View',
												'householdIndicator/'.str_replace(' ','+',$indicators).'/'.$key
											);

											?>
											</td>
											
										</tr>
											<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
                </div>
            </div>
        </div>
    </div>
</div>