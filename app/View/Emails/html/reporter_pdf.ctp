
<html>
<head>
    <Style type="text/css">
    body {background-color:#ffffff; color:#000000; font-family:Verdana, Arial, Helvetica, sans-serif; text-align:center;}
    .dahar-img {width: 250px;padding: 5px 0px 0px;}
    .holder {font-size:9px; width:99%;}
    .holder-style {padding: 2px 0px; font-size:9px;}
    .mailbody-style {width: 600px; background: white;  font-size: 13px;border: 1px solid #9E9E9E;}
    .img-div-style {text-align: center; border-bottom: 1px solid #2369B1;background-color: #004E90 !important;}
    .main-div-style {padding: 10px; text-align: left;}
    .p-style {font-family:sans-serif;}
    .footer-div-style {border-top: 1px solid #2369B1; padding: 20px; text-align: center; color: gray;}
    .track_order_button_div{font-family: Helvetica,Arial,sans-serif;font-size: 14px;color: #777777;text-align: center;}
    .track_order_button_div a{text-decoration: none!important;background-color: crimson;border-radius: 5px;color: #ffffff;display: inline-block;font-family: 'Cabin',Helvetica,Arial,sans-serif;font-size: 15px;line-height: 45px;text-align: center;width: 155px;font-weight: bold;}
    @media screen and (min-width: 21px) and (max-width: 320px) {
        .track_order_button_div a{text-decoration: none!important;background-color: crimson;border-radius: 5px;color: #ffffff;display: inline-block;font-family: 'Cabin',Helvetica,Arial,sans-serif;font-size: 15px;line-height: 29px;text-align: center;width: 100px;font-weight: bold;}
    }
    @media screen and (min-width: 321px) and (max-width: 850px) {
        .track_order_button_div a{text-decoration: none!important;background-color: crimson;border-radius: 5px;color: #ffffff;display: inline-block;font-family: 'Cabin',Helvetica,Arial,sans-serif;font-size: 15px;line-height: 36px;text-align: center;width: 130px;font-weight: bold;}
    }
    </style>
</head>
<body>
    <div class="holder holder-style" align="center">
        <div class='MailBody mailbody-style'>
            <div class="img-div-style">
                <a class="logo" style = "text-decoration: none;" href="<?php echo Configure::read('SITE_URL');?>"><span style="color: white; font-size: 21px; padding: 5px 0px;">OOSC Jammu & Kashmir</span></a>
            </div>
            <div class="main-div-style">
                <span>Hello <?php print_r($data['name']);?>,</span><br/>
                <?php if(isset($data['status_message']) && !empty($data['status_message'])){?>
                <p class="p-style"><?php print_r($data['status_message']);?> For more information you can track the child status with the following details.</p>
                <?php } else {?>
                <p class="p-style">The reported child's information has been sent to concerned block level. You can track the child status in approximate 10 days with the following details.</p>
                <?php }?>
                <p class="p-style">Report ID: <?php print_r($data['report_id']);?><br/>Reporter's Mobile Number: <?php print_r($data['reporter_mobile']);?></p>
                <div class="track_order_button_div">
                    <a href="<?php echo Configure::read('SITE_URL').'reporter/trackChild';?>">
                        <div class="track_order_button">
                            <div>Track Child</div>
                        </div>
                    </a>
                </div>
                Regards,
                <br/>
                <a href='<?php echo Configure::read('WEBSITE_URL');?>'>TALAASH - Out-of-School Jammu & Kashmir</a>
                <br/>
                <br/>
            </div>
            <div class='footerdiv_content footer-div-style'>
                Support Email: <b class = 'footertext'>jktalaash@gmail.com</b>
            </div>
        </div>
    </div>
</body>
</html>