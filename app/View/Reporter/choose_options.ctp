<div class="loader-overlay"></div>
<div class="loader">
    <?php echo $this->Html->image('loader.gif', array('alt' => 'loading...')); ?>
</div>   
<style>
    .form-control[readonly] {
        cursor: not-allowed;
    }
    .pickadate-accessibility {
        cursor: pointer !important;
    }
</style>

<div class="childOptions">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6">
            <div class="card optionDetails" style="background-color:#274379">
                <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'reportChild')); ?>">
                    <?php echo $this->Html->image('report.png', array('alt' => 'Report a Child')); ?>
                    <h5>Report Out-of-School Child <i class="icon-circle-right2"></i></h5>
                </a>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6">
            <div class="card optionDetails" style="background-color:#ffd05b">
                <a href="<?php echo $this->Html->url(array('controller' => 'reporter', 'action' => 'trackChild')); ?>">
                    <?php echo $this->Html->image('track.png', array('alt' => 'Track Child')); ?>
                    <h5>Track Reported Out-of-School Child <i class="icon-circle-right2"></i></h5>
                </a>
            </div>
        </div>
    </div>
</div>

<style>

    .content-wrapper {
        background: url(../img/background.png);
        background-repeat: no-repeat;
        background-size: cover;
        position: relative;
    }
    .content-wrapper:before {
        position: absolute;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.6);
        content: '';
        width: 100%;
        height: 100%;
        top: 0;
    }
    .content-wrapper .footer {
        color: #fff;
        opacity: 1;
        z-index: 9999;
        position: relative !important;
    }
</style>