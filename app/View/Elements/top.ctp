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
                            if($this->params['controller'] == 'reports' || $this->params['controller'] == 'dashboards'){
                                if(isset($norecord) && !empty($norecord)) {
                                    echo '<a href="javascript://" class="btn btn-link btn-float has-text" onclick="alert(\'No record found to export into excel.\')"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
                                } else {
                                    //added changes to consider the 'surveyProgressDashboard' also for the instant export. By Saurav Choudhary on 29-Jan-2022. Task #127532
                                    if($this->params['controller'] =='reports'  || ($this->params['controller'] =='dashboards' && in_array($this->params['action'], ['surveyProgressDashboard']))){
                                            echo '<button="" onclick="exportReport()" class="btn btn-link btn-float has-text" ><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></button>';
                                    }else{
                                            echo '<a href="" class="btn btn-link btn-float has-text" data-toggle = "modal" data-target = "#export_type"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
                                    }
                                }
                            }
                            //Condition not to add the export button on the Report a child by outsider. Added by Arihant Jain on 06-Oct-2021 (PMS ID: 124730) 
                            elseif($this->params['action'] != 'reportedChildrenList'){
                                //Code for export button uncommented by Arihant Jain on 05-Oct-2021 (PMS ID: 124730)
                                if(isset($norecord) && !empty($norecord)) {
									if($this->params['controller'] !='reports') {
										echo '<a href="javascript://" class="btn btn-link btn-float has-text" onclick="alert(\'No record found to export into excel.\')"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
									}
                                } else if($this->params['controller'] !='reports'){
                                    echo '<a href="" class="btn btn-link btn-float has-text" data-toggle = "modal" data-target = "#export_type"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
                                }
                            }
                        } else if($button['type']=='list'){
                            echo '<a href="'.$button['url'].'" class="btn btn-link btn-float has-text"><i class="icon-list3 text-primary"></i> <span>'.$button['title'].'</span></a>';
                               
                        }
                        else if($button['type']=='add'){
                            echo '<a href="'.$button['url'].'" class="btn btn-link btn-float has-text"><i class="icon-plus2 text-primary"></i> <span>'.$button['title'].'</span></a>';

                        }
                        else if($button['type']=='import'){ // a new import button added to render on the listing page - by Amit w.r.t @task #119826
                           echo '<a href="'.$button['url'].'" class="btn btn-link btn-float has-text" data-toggle="modal" id="importPopupButton" data-target="#'.$button['data-target'].'"><i class="icon-file-excel text-primary"></i><span>'.$button['title'].'</span></a>';
                           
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
