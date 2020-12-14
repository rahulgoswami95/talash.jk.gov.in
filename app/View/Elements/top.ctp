<!-- Page header -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title pt-30 pb-20">
            <h4><?php if(isset($pagetitle)) { echo $pagetitle; } ?></h4>
        </div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <div class="heading-btn-group">
                    </div>
                <?php if(isset($buttons)){
                    foreach($buttons as $button){
                        if($button['type']=='export'){
                            //Commentung the code to hide the excel export button from everywhere. By Akash On 30-Nov-2020
//                            if(isset($norecord) && !empty($norecord)) {
//                                echo '<a href="javascript://" class="btn btn-link btn-float has-text" onclick="alert(\'No record found to export into excel.\')"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
//                             
//                            } else {
//                                echo '<a href="" class="btn btn-link btn-float has-text" data-toggle = "modal" data-target = "#export_type"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
//                            }
                        } else if($button['type']=='list'){
                            echo '<a href="'.$button['url'].'" class="btn btn-link btn-float has-text"><i class="icon-list3 text-primary"></i> <span>'.$button['title'].'</span></a>';
                               
                             }
                             else if($button['type']=='add'){
                                echo '<a href="'.$button['url'].'" class="btn btn-link btn-float has-text"><i class="icon-plus2 text-primary"></i> <span>'.$button['title'].'</span></a>';
                          
                           }
                        }
                }
                ?>
            </div>
        </div>
    </div>
    <div class="breadcrumb-line">
        <ul class="breadcrumb pt-5 pb-5">            
            <li><a href="<?php echo $this->Html->url("/") ;?>"><i class="icon-home2 position-left"></i></a></li>
            <?php if(isset($breadcrumbs)) {
                foreach($breadcrumbs as $breadcrumb) {
                    echo '<li class="active"><a href="'.$breadcrumb['url'].'">'.$breadcrumb['title'].'</a></li>';
                }
                
            } ?>
            
        </ul>
    </div>
</div>
<!-- /page header -->
