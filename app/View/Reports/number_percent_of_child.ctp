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
									<?php $counter =0;
									foreach($childrenCount as $key => $indicators){
                                                                            //added changes to not show the 'Aadhaar is available and shown' report as we do not use this option in oosc j&k. By Saurav Choudhary on 28-Feb-2022. Bug #127553
                                                                            if(!in_array($indicators, ["Aadhaar is available and shown "])){?>
									<tr>
									
											<td><?php echo $counter+1; ?></td>
											<td><?php echo $indicators; ?></td>
											<td>
											<?php
											echo $this->Html->link(
												'View',
												'numberPercentChildrenIndicator/'.str_replace(' ','+',$indicators).'/'.$key
											);
											$counter++;
											?>
											</td>
											
										</tr>
                                                                        <?php }} ?>
									</tbody>
								</table>
							</div>
						</div>
                </div>
            </div>
        </div>
    </div>
</div>