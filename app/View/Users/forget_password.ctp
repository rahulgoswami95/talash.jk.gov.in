
<style>
	body.forgotpassword-container {
		background: url(../img/login-bg.png) no-repeat;
		background-size: cover;
	}
	.panel.panel-body.login-form {
		margin-bottom: 0;
	}
	.contentDetails {
		background: rgb(1, 135, 210, 75%);
		border-radius: 5px;
		max-width: 900px;
		margin: 0 auto;
	}
	.leftSection {
		padding: 20px;
		text-align: center;
		width: 100%;
	}
	.leftSection img {
		margin: 0 auto;
	}
	.leftSection {
		padding: 20px;
		text-align: center;
		width: 100%;
		height: 430px;
		vertical-align: middle;
		display: table;
	}
	.leftSectionCell {
		height: 100%;
		vertical-align: middle;
		display: table-cell;
		padding-top: 22px;
	}
	.centerLogo {
		margin-top: 60px;
	}
	.centerLogo p {
		color: #fff;
		margin-top: 20px;
		font-size: 16px;
	}
	.panel.panel-body.login-form {
		margin-bottom: 0;
		padding: 10px 0;
		border-radius: 0;
	}
	.btn.btn-ornge {
		background: #eaa130;
		color: #fff;
		margin-top: 20px;
		text-transform: uppercase;
	}
	.login-form h5.content-group-lg {
		text-align: left;
		margin-top: 0px;
		padding: 0 10px 10px;
		border-bottom: 2px solid #ececec;
		text-transform: uppercase;
		margin-bottom: 0 !important;
	}
	.loginFields {
		padding: 0 40px;
                padding-top:17px;
	}
	button.btn.bg-blue.btn-block {
		background: #2196f3;
		color: #fff;
		text-transform: uppercase;
	}
	.loginFields .form-control {
		border: 0;
		border-bottom: 1px solid #ccc;
		border-radius: 0;
	}
	.loginFields .form-group:first-child {
		margin-bottom: 10px;
	}
	@media (min-width: 769px){
	.page-container {
		height: 100vh;
	}
	.content-wrapper{
		vertical-align: middle;
	}
	.content {
		padding: 0 20px 20px 20px;
	}

	}
	@media(max-width:769px){
		body.forgotpassword-container .page-container{
			background: url(../img/login-bg.png) no-repeat;
			background-size: cover;
		}
		body.forgotpassword-container{
			background: transparent;
			background-size: cover;
		}
	}
	@media(max-width:760px){
		.leftSection{height:auto;}
			.content {
			padding: 0;
		}
		.form-group.login-options {
			text-align: left;
		}
	}

	</style>

<div class="contentDetails">
	<div class="row">
		<div class="col-lg-6 col-md-6 col-sm-6">
			<div class="leftSection">
				<div class="leftSectionCell">
					<div class="topLogo">
						<?php echo $this->Html->image('combine-logo.png', array('class' => 'img-responsive', 'alt' => 'SAMAGRA SHIKSHA'));?>
					</div>
					<div class="centerLogo">
						<?php echo $this->Html->image('text-logo.png', array('class' => 'img-responsive', 'alt' => 'DAHAR'));?>
						<p>Door to door survey to identify and enroll <br/>Out-of-School Children</p>
						<a href="http://www.talaashjk.org/about/" target="_blank" class="btn btn-ornge">Know more</a>
					</div>
                                        <div class="topLogo">
                                            <div class="login-development-partner-div">Development Partner<br><div class="login-development-partner-img"><?php echo $this->Html->image('unicef_vector_extra_small.png', array('class' => 'img-responsive', 'alt' => 'Unicef')); ?></div></div>
                                            <div class="login-powered-by-div">Powered By<br><div class="login-powered-by-img"><?php echo $this->Html->image('velocity_extra_small.png', array('class' => 'img-responsive', 'alt' => 'Velocity')); ?></div></div>
                                        </div>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-md-6 col-sm-6">
			<!-- Advanced login -->
			<?php
			echo $this->Form->create('OoscUser', array("id" => "forgot_password", 'type' => 'post'));
            ?>
				<div class="panel panel-body login-form">
					<div class="text-center">
						<h5 class="content-group-lg">Forgot Password</h5>
						<div class="icon-object" style="border:0"><?php echo $this->Html->image('forgotpassword-icon.jpg', array('class' => 'img-responsive', 'alt' => 'Forgot Password'));?></div>
						
					</div>
					<div class="loginFields">
					
						<div class="form-group form-group-material has-feedback has-feedback-left">
							<label class="control-label">Enter Username</label>
							<?php
							//Username
                                                        echo $this->Form->input("ou_user_name", array('type' => 'text', 'class' => 'form-control', 'label' => false, 'div' => false, 'placeholder' => 'Enter Username', 'data-rule-requiredMin2Max20' => 'true'));
							?>
							<div class="form-control-feedback">
								<i class="icon-user text-muted"></i>
							</div>
						</div>
                                                
						<div class="form-group">
							<?php
							echo $this->Form->submit(
									'Request Password Reset', array('class' => 'btn bg-primary btn-block')
							);
							echo $this->Form->end();
							?>
						</div>
						
						<!-- Footer -->
                        <div class="footer text-muted text-center mt-20">
                            Support Email: <a href="mailto:jktalaash@gmail.com">jktalaash@gmail.com</a><br/>
                        </div>  
                        <!-- /footer -->
					</div>
				</div>
			<?php
			echo $this->Form->end();
			?>
		<!-- /advanced login -->
		</div>
	</div>
</div>