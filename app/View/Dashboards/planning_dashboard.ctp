<div class="row mb-20">
	<div class="col-md-12">
		<div class="row">
			<div class="col-md-4">
				<select class="form-control select-size-lg">
					<option value="">District</option>
					<option value="1">Araria</option>
					<option value="2">Aurangabad</option>
					<option value="3">Begusarai</option>
					<option value="4">Bhojpur</option>
					<option value="5">Buxar</option>
					<option value="6">Gaya</option>
					<option value="7">Gopalganj</option>
					<option value="8">Jehanabad</option>
					<option value="9">Khagaria</option>
					<option value="10">Kishanganj</option>
				</select>
			</div>
			<div class="col-md-4">
				<select class="form-control select-size-lg">
					<option value="">Block</option>
					<option value="1">Ajitnagar</option>
					<option value="2">Baghua Dibiganj</option>
					<option value="3">Barhepara</option>
					<option value="4">Basmatiya</option>
					<option value="5">Chakorwa</option>
					<option value="6">Hanumannagar</option>
					<option value="7">Kochgaon</option>
					<option value="8">Lachhmipur</option>
					<option value="9">Maheshpatti</option>
					<option value="10">Patehpur Arazi</option>
				</select>
			</div>
			<div class="col-md-4">
				<select class="form-control select-size-lg">
					<option value="">Age Group</option>
					<option value="1">3-5+</option>
					<option value="2">6-10+</option>
					<option value="3">11-13+</option>
					<option value="4">14-15+</option>
					<option value="5">16-17+</option>
				</select>
			</div>
			<!--<div class="col-md-2">
				<button class="btn btn-primary pull-left mr-20">Reset</button>
				<button class="btn btn-success pull-left">Filter</button>
			</div>-->
		</div>
	</div>
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Planned OOSC</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height: 500px;" id="planned_oosc"></div>
				</div>
				<em class="text-grey"><small>Last Updated: 22-Nov-2020 04:00 PM</small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Planned/Unplanned OOSC Comparison</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="planning_oosc_comparison"></div>
				</div>
				<em class="text-grey"><small>Last Updated: 22-Nov-2020 04:00 PM</small></em>
			</div>
		</div>
	</div> 
	<div class="col-sm-6">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Enrolled/Not Enrolled OOSC Comparison</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="enrolment_oosc_comparison"></div>
				</div>
				<em class="text-grey"><small>Last Updated: 22-Nov-2020 04:00 PM</small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Enrolled OOSC</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_enrolment"></div>
				</div>
				<em class="text-grey"><small>Last Updated: 22-Nov-2020 04:00 PM</small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Enrolled OOSC by Class</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_enrolment_class"></div>
				</div>
				<em class="text-grey"><small>Last Updated: 22-Nov-2020 04:00 PM</small></em>
			</div>
		</div>
	</div> 
</div>

<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10">
				<h4 class="panel-title pull left">Distribution of Not Enrolled OOSC by Reasons</h4>
				<div class="heading-elements">
					<ul class="icons-list">
						<li><a data-action="reload"></a></li>
					</ul>
				</div>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-fixed-height has-maximum-width" id="oosc_by_reasons"></div>
				</div>
				<em class="text-grey"><small>Last Updated: 22-Nov-2020 04:00 PM</small></em>
			</div>
		</div>
	</div> 
</div>