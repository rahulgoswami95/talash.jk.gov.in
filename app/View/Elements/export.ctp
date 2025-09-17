<div class="modal fade" id="export_type" tabindex="-1" role="dialog" aria-labelledby="modal-label">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="modal-label">Export to Excel Options</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <?php if(isset($controller) && isset($params) && !in_array($controller, ['survey']) && !in_array($params, ['households', 'children'])){?>
                    <div class="col-md-6 form-group">
                        <div id="quickExportBtn" class="bg-primary p-10 text-center" style="cursor: pointer;" onclick="switch_export_modal_class('quickExportBtn')">
                            Quick Export<br>(1000 Rows)
                        </div>
                    </div>
                    <script>
                        $(document).ready(function () {
                            $("#scheduleExport").hide();
                        });
                    </script>
                    <?php } else { ?>
                    <script>
                        $(document).ready(function () {
                            $("#scheduleExportBtn").addClass('bg-primary');
                            $("#scheduleExportBtn").removeClass('bg-scale-1');
                            $("#quickExportBtn").addClass('bg-scale-1');
                            $("#quickExportBtn").removeClass('bg-primary');
                            $("#scheduleExport").show();
                            $("#quickExport").hide();
                        });
                    </script>
                    <?php } ?>
                    <div class="col-md-6 form-group">
                        <div id="scheduleExportBtn" class="bg-scale-1 p-10 text-center" style="cursor: pointer;" onclick="switch_export_modal_class('scheduleExportBtn')">
                            Full Export<br>(All Rows)
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <?php if(isset($controller) && isset($params)){?>          
                    <button id="quickExport" type="button" class="btn btn-primary" data-dismiss="modal" onclick="scheduleExport('<?php echo $this->Html->Url(array('controller' => $controller, 'action' => 'export', $params, $filterOptions)); ?>', false)">Submit</button>
                    <button id="scheduleExport" type="button" class="btn btn-primary" data-dismiss="modal" onclick="scheduleExport('<?php echo $this->Html->Url(array('controller' => $controller, 'action' => 'scheduleExport', $params, $filterOptions)); ?>', true)">Submit</button>    
                <?php } ?>
            </div>
        </div>
    </div>
</div>
