
<style>
    .brandLogo img{max-width: 85px;}
</style>

<div class="row">
    
    <div class="col-lg-8 col-md-8 col-sm-6">
        <div class="card">
            <h5 class="card-header">About Us</h5>
            <div class="card-body">
                <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages.</p>
                <p class="text-justify">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source.</p>
                <div class="row">
                    <div class="col-lg-8 col-md-8 col-sm-6">
                        <ul style="list-style-type: circle !important;">
                            <li>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. </li>
                            <li>The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</li>
                            <li>Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy.</li>
                            <li>Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</li>
                            <li>The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</li>
                            <li>Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy.</li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <?php echo $this->Html->image('about_us.jpeg', array('class' => 'logo', 'width' => '100%', 'alt' => 'About Us'));?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="card">
            <h5 class="card-header">Login</h5>
            <div class="card-body">
            <?php
                echo $this->Form->create('OoscUser', array("id" => "login", 'type' => 'post'));
            ?>
                <div class="login-form">
                    <div class="text-center">
                        <!--Added the Logo on the login page. By Akash On 27-Nov-2020-->
                        <!--<div class="border-slate-300 text-slate-300"><?php echo $this->Html->image('apple-touch-icon-logo.png', array('class' => 'logo', 'width' => '180', 'alt' => 'Server Logo'));?></div>-->
                        <!--<h5 class="content-group">Login to your account <small class="display-block">Enter your credentials below</small></h5>-->
                        <?php //echo $this->element('flash'); ?>
                        <div class="icon-object border-slate-300 text-slate-300"><i class="icon-reading"></i></div>
                        <h5 class="content-group"><small class="display-block">Enter your credentials below</small></h5>
                    </div>

                    <div class="form-group has-feedback has-feedback-left">
                        <div class="form-control-feedback">
                            <i class="icon-user text-muted"></i>
                        </div>
                        <?php
                        //Username //
                        if (isset($_COOKIE["member_login"])) {
                            $username = $_COOKIE["member_login"];
                            echo $this->Form->input("ou_user_name", array('type' => 'text', 'class' => 'form-control', 'label' => false, 'div' => false, 'placeholder' => 'Username', 'data-rule-requiredMin2Max20' => 'true', 'value' => $username));
                        } else {
                            echo $this->Form->input("ou_user_name", array('type' => 'text', 'class' => 'form-control', 'label' => false, 'div' => false, 'placeholder' => 'Username', 'data-rule-requiredMin2Max20' => 'true'));
                        }
                        ?>

                    </div>

                    <div class="form-group has-feedback has-feedback-left">
                        <div class="form-control-feedback">
                            <i class="icon-lock2 text-muted"></i>
                        </div>
                        <?php
                        //Password //
                        echo $this->Form->input("ou_password", array('type' => 'password', 'class' => 'form-control', 'label' => false, 'div' => false, 'placeholder' => 'Password', 'data-rule-mandatory' => 'true'));
                        ?>

                    </div>

                    <div class="">
                            <div class="checkbox-custom checkbox-primary">
                                <input type="checkbox" id="remember" name="remember" value="1" checked>
                                <label class="check" for="remember">Remember me</label>
                            </div>
                    </div>

                    <div class="form-group">
                        <?php
                        echo $this->Form->submit(
                                'Sign in', array('class' => 'btn btn-primary btn-block')
                        );
                        echo $this->Form->end();
                        ?>

                    </div>

                </div>
             <?php
                        echo $this->Form->end();
             ?>
    
            </div>
        </div>
    </div>
</div>