<div class="modal fade" id="reported_child_export_type" tabindex="-1" role="dialog" aria-labelledby="modal-label">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="modal-label">Export to Excel/PDF </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <div id="excelExportBtn" class="bg-primary p-10 text-center" style="cursor: pointer;" onclick="reported_child_switch_export_modal_class('excelExportBtn')">
                            Export to Excel
                        </div>
                    </div>
                    
                    <div class="col-md-6 form-group">
                        <div id="pdfExportBtn" class="bg-scale-1 p-10 text-center" style="cursor: pointer;" onclick="reported_child_switch_export_modal_class('pdfExportBtn')">
                            Export to PDF
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <?php if(isset($controller) && isset($params)){?>          
                    <button id="excelExport" type="button" class="btn btn-primary" data-dismiss="modal" onclick="scheduleExport('<?php echo $this->Html->Url(array('controller' => $controller, 'action' => 'export', $params, $filterOptions)); ?>', false)">Submit</button>
                    <button id="pdfExport" type="button" class="btn btn-primary" data-dismiss="modal" onclick="scheduleExport('<?php echo $this->Html->Url(array('controller' => $controller, 'action' => 'reportedChildPdfExport', $params, $filterOptions)); ?>', false)">Submit</button>    
                <?php }?>
            </div>
        </div>
    </div>
</div>
