<form name="form_household" id="form_household" class="validateJs" enctype="multipart/form-data">
        <?php echo $this->MyForm->csrfField();?>
	<div class="panel panel-default add-campaign-panel">
		<div class="panel-body">
			<div class="default_layout">
				<div class="default_step">
					<!--School Details-->
					<h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">1</span> Area Details <small class="display-block">Fill up the fields given below</small></h5>
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="district">District<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="district" name="district" data-rule-mandatory="true">
									<option value="">Select District</option>
									<option value="2013">Bokaro</option>
									<option value="2003">Chatra</option>
									<option value="2007">Deoghar</option>
									<option value="2012">Dhanbad</option>
									<option value="2011">Dumka</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="block">Zone<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="block" name="block" data-rule-mandatory="true">
									<option value="">Select Zone</option>
									<option value="201614">Albert Ekka</option>
									<option value="201012">Amrapara</option>
									<option value="201724">Anandpur</option>
									<option value="201410">Angara</option>
									<option value="202305">Arki</option>
								</select>
							</div>
						</div>
					
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="cluster">Cluster<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="cluster" name="cluster" data-rule-mandatory="true">
									<option value="">Select Cluster</option>
									<option value="2017070140">AMS Jagannathpur Boys</option>
									<option value="2017100080">AMS Khuntpani</option>
									<option value="2017100082">AMS Lota</option>
									<option value="2017150054">AMS Manoharpur</option>
									<option value="2003060008">AMS Bachra</option>
								</select>
							</div>
						</div>
						
					</div>
					
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="panchayat">Panchayat/Municipal<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="panchayat" name="panchayat" data-rule-mandatory="true">
									<option value="">Select Panchayat/Municipal</option>
									<option value="202413044">A.K.Dutto</option>
									<option value="202413045">A.K.Coilery</option>
									<option value="201807026">Aadang</option>
									<option value="200908007">Aagloei</option>
									<option value="201608002">Aanjan</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="village">Village/Ward<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="village" name="village" data-rule-mandatory="true">
									<option value="">Select Village/Ward</option>
									<option value="201719002">Aachu</option>
									<option value="202206072">Aadhe</option>
									<option value="200908043">Aagloei</option>
									<option value="200605325">Aahardih</option>
									<option value="200908156">Aahmadpur</option>
								</select>
							</div>
						</div>
					
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="habitation">Habitation<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="habitation" name="habitation" data-rule-mandatory="true">
									<option value="">Select Habitation</option>
									<option value="20030427102">Aahar Tola</option>
									<option value="20090700109">Aamarchua</option>
									<option value="20090206401">Aambadiha</option>
									<option value="20090700112">Aambatoli</option>
									<option value="20090308801">Aamdanga</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default add-campaign-panel">
		<div class="panel-body">
			<div class="default_layout">
				<div class="default_step">					
					<!--Household Details-->
					<h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">2</span> Household Details <small class="display-block">Fill up the fields given below</small></h5>
					<div class="row">
						<div class="col-lg-2 col-md-2 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="household_no">Household No.<span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="household_no" name="household_no" data-rule-mandatory="true" value=""/>
							</div>
						</div>
						
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="household_head_name">Name of Head of Household<span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="household_head_name" name="household_head_name" data-rule-mandatory="true" value=""/>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="gender_head">Gender of Family Head<span class="text-danger"> *</span></label>
								<label class="radio-inline">
									<input type="radio" name="gender_head">
									Female
								</label>
								<label class="radio-inline">
									<input type="radio" name="gender_head" checked="checked">
									Male
								</label>
                                                                <label class="radio-inline">
									<input type="radio" name="gender_head">
									Transgender
								</label>
							</div>
						</div>
						
					</div>
					
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="marital_status">Marital Status<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="marital_status" name="marital_status" data-rule-mandatory="true">
									<option value="">Select Marital Status</option>
									<option value="1">Married</option>
									<option value="2">Widowed</option>
									<option value="3">Separate</option>
									<option value="4">Divorced</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="religion">Religion<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="religion" name="religion" data-rule-mandatory="true">
									<option value="">Select Religion</option>
									<option value="1">HIndu</option>
									<option value="2">Islam</option>
									<option value="3">Christian</option>
									<option value="4">Others</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="social_category">Social Category<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="social_category" name="social_category" data-rule-mandatory="true">
									<option value="">Select Social Category</option>
									<option value="1">ST</option>
									<option value="2">SC</option>
									<option value="3">OBC</option>
									<option value="4">Others</option>
								</select>
							</div>
						</div>
						
					</div>
					
					<div class="row">
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="main_occupation">Main Occupation<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="main_occupation" name="main_occupation" data-rule-mandatory="true">
									<option value="">Select Main Occupation</option>
									<option value="1">Cultivator</option>
									<option value="2">Animal Husbandory</option>
									<option value="3">Agricultural Wage Labour</option>
									<option value="4">Non-Agricultural Wage Labour</option>
									<option value="5">Sel Employed</option>
									<option value="6">Regular Wage</option>
									<option value="7">Salaried</option>
									<option value="8">Any Other</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="is_in_bpl">BPL Status<span class="text-danger"> *</span></label>
								<label class="radio-inline">
									<input type="radio" name="is_in_bpl">
									No
								</label>
								<label class="radio-inline">
									<input type="radio" name="is_in_bpl" checked="checked">
									Yes
								</label>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default add-campaign-panel">
		<div class="panel-body">
			<div class="default_layout">
				<div class="default_step">					
					<!--Family Details-->
					<h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">3</span> Family Details <small class="display-block">Fill up the fields given below</small></h5>
					<div class="row">
						<div class="table-responsive col-lg-12 col-md-12 col-sm-12">
							<div class="form-group">
								<table id="household_table" class="table table-bordered table-responsive">
									<thead>
										<tr>
											<th colspan="4" style="text-align:center">Number of family members</th>
										</tr>
										<tr>
											<th>Male</th>
											<th>Female</th>
                                                                                        <th>Transgender</th>
											<th>Total</th>
										</tr>
									</thead>
									<tbody>
										<tr id="clone">
											<td>
												<input type="text" class="form-control" id="family_male" name="family_male" value="" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="family_female" name="family_female" value="" data-rule-digit="true" />
											</td>
                                                                                        <td>
												<input type="text" class="form-control" id="family_transgender" name="family_transgender" value="" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="family_total" name="family_total" value="" data-rule-digit="true" />
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					
					<div class="row mt-20">
						<div class="table-responsive col-lg-12 col-md-12 col-sm-12">
							<div class="form-group">
								<table id="household_table" class="table table-bordered table-responsive">
									<thead>
										<tr>
											<th colspan="5" style="text-align:center">Number of family members by age group</th>
										</tr>
										<tr>
											<th>0-2 years</th>
											<th>3-5 years</th>
											<th>6-13 years</th>
											<th>14-18 years</th>
											<th>Total</th>
										</tr>
									</thead>
									<tbody>
										<tr id="clone">
											<td>
												<input type="text" class="form-control" id="family_02" name="family_02" value="" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="family_35" name="family_35" value="" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="family_613" name="family_613" value="" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="family_1418" name="family_1418" value="" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="family_total_by_age" name="family_total_by_age" value="" data-rule-digit="true" />
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default add-campaign-panel">
		<div class="panel-body">
			<div class="default_layout">
				<div class="default_step">
					<!--Family Migration Details-->
					<h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">4</span> Migration Details <small class="display-block">Fill up the fields given below</small></h5>
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="seasonal_migration">Seasonal Migration Category<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="seasonal_migration" name="seasonal_migration" data-rule-mandatory="true">
									<option value="">Select Migration Category</option>
									<option value="1">Out Migration</option>
									<option value="2">In Migration</option>
									<option value="3">No Migration</option>
								</select>
							</div>
						</div>
					</div>

					<h6 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Out Migration Details </h6>
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="when_migrated">When did family migrated from the native place ?<span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="when_migrated" name="when_migrated" value="" />
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="when_return">When family will return from the migrated place ?<span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="when_return" name="when_return" value="" />
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="where_migrated">Where did family migrated ?<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="where_migrated" name="where_migrated" data-rule-mandatory="true">
									<option value="">Select</option>
									<option value="1">Within district</option>
									<option value="2">Outside the district but within the state</option>
									<option value="3">Outside the state</option>
								</select>
							</div>
						</div>
						
					</div>
					
					<div class="row">						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="state">Name of the state/UT from where family migrated ?<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="state" name="state" data-rule-mandatory="true">
									<option value="">Select State</option>
									<option value="1">Andaman & Nicobar</option>
									<option value="2">Andhra Pradesh</option>
									<option value="3">Arunachal Pradesh</option>
									<option value="4">Assam</option>
									<option value="5">Chandigarh</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="who_migrated">Who migrated with the family ?<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="who_migrated" name="who_migrated" data-rule-mandatory="true">
									<option value="">Select Who Migrated</option>
									<option value="1">Only adult males</option>
									<option value="2">Only adult Females</option>
									<option value="3">Only adult Male and female both</option>
									<option value="4">Child with either parent</option>
									<option value="5">Only children</option>
									<option value="6">Whole family</option>
								</select>
							</div>
						</div>
					</div>
					
					<h6 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">In Migration Details </h6>
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="when_migrated">When did you migrated from your native place ?<span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="when_migrated" name="when_migrated" value="" />
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="when_return">When will you return to your native place ?<span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="when_return" name="when_return" value="" />
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="where_migrated">Where did you come from ?<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="where_migrated" name="where_migrated" data-rule-mandatory="true">
									<option value="">Select</option>
									<option value="1">Within district</option>
									<option value="2">Outside the district but within the state</option>
									<option value="3">Outside the state</option>
								</select>
							</div>
						</div>
						
					</div>
					
					<div class="row">						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="state">Name of the state/UT from where did you come ? <span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="state" name="state" data-rule-mandatory="true">
									<option value="">Select State</option>
									<option value="1">Andaman & Nicobar</option>
									<option value="2">Andhra Pradesh</option>
									<option value="3">Arunachal Pradesh</option>
									<option value="4">Assam</option>
									<option value="5">Chandigarh</option>
								</select>
							</div>
						</div>
						
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="who_migrated">Who did migrate with you ?<span class="text-danger"> *</span></label>
								<select type="text" class="form-control select" id="who_migrated" name="who_migrated" data-rule-mandatory="true">
									<option value="">Select Who Migrated</option>
									<option value="1">Only adult males</option>
									<option value="2">Only adult Females</option>
									<option value="3">Only adult Male and female both</option>
									<option value="4">Child with either parent</option>
									<option value="5">Only children</option>
									<option value="6">Whole family</option>
								</select>
							</div>
						</div>
					</div>
					
					
					<div class="row">
						<div class="col-sm-12 mt-20 mb-20 text-center">
							<input type="button" class="btn btn-default mr-10" name="cancel" id="cancel" value="Cancel" />
							<input type="submit" class="btn btn-success mr-10" name="submit" id="submit" value="Save and Add Children" />
							<input type="submit" class="btn btn-success" name="submit" id="submit" value="Save and Finish" />
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
