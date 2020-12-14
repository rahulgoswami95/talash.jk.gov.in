<div class="row">
    <div class="col-md-12">
        <form name="OoscChildrenTempDetail" id="search_children" action="<?php echo $this->Html->url(array('controller' => 'dashboards', 'action' => 'listDashboard')); ?>" method="post">
            <div class="panel panel-flat border-top-success">
                <div class="panel-body">
                    <div class="row mb-10">
                        <div class="col-md-3">
							<div class="form-group">
								<label for="district">District</label>
								<select name="district" class="form-control select" id="district">
									<option value="0">All</option>
									<option value="2013">BOKARO</option>
									<option value="2003">CHATRA</option>
									<option value="2007">DEOGHAR</option>
									<option value="2012">DHANBAD</option>
									<option value="2011">DUMKA</option>
									<option value="2001">GARHWA</option>
									<option value="2006">GIRIDIH</option>
									<option value="2008">GODDA</option>
									<option value="2016">GUMLA</option>
									<option value="2004">HAZARIBAG</option>
									<option value="2019">JAMTARA</option>
									<option value="2023">KHUNTI</option>
									<option value="2005">KODARMA</option>
									<option value="2022">LATEHAR</option>
									<option value="2015">LOHARDAGA</option>
									<option value="2010">PAKAUR</option>
									<option value="2002">PALAMU</option>
									<option value="2017">PASHCHIMI SINGHBHUM</option>
									<option value="2018">PURBI SINGHBHUM</option>
									<option value="2024">RAMGARH</option>
									<option value="2014">RANCHI</option>
									<option value="2009">SAHIBGANJ</option>
									<option value="2020">SARAIKELA-KHARSAWAN</option>
									<option value="2021">SIMDEGA</option>
								</select>            
							</div>
						</div>
						
						<div class="col-md-3">
							<div class="form-group">
								<label for="block">Block</label>
								<select name="block" class="form-control select" id="block">
									<option value="0">All</option>
								</select>
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								<label for="cluster">Cluster</label>
								<select name="cluster" class="form-control select" id="cluster">
									<option value="0">All</option>
								</select>
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								<label for="panchayat">Panchayat</label>
								<select name="panchayat" class="form-control select" id="panchayat">
									<option value="0">All</option>
								</select>
							</div>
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
                                    <th>Village Name</th>
									<th>Tola (Surveyed)</th>
									<th>Tola (Survey Pending)</th>
                                    <th>Children Identified</th>
                                    <th>Children Planned</th>
                                    <th>Children Enrolled</th>
                                    <th>Children Monitored</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>BONGASAURI (202416174)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>2</td>
                                    <td>DUMARDIHA (202416044)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>3</td>
                                    <td>KORIYA TAND (202416043)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>4</td>
                                    <td>KARO (202416042)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>5</td>
                                    <td>BAMHANI (202416041)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>6</td>
                                    <td>BONGAI (202416040)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>7</td>
                                    <td>JAMUA BERA (202416039)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>8</td>
                                    <td>PANCHA (202416038)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>9</td>
                                    <td>URBA (202416037)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
								<tr>
                                    <td>10</td>
                                    <td>PUTRIDIH (202416036)</td>
									<td>10</td>
									<td>20</td>
									<td>75</td>
									<td>50</td>
									<td>23</td>
									<td>10</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <?php //echo $this->element('table_paginator'); ?>
                </div>
            </div>
        </form>
    </div>
</div>