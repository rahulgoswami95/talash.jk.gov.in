<?php
$replaceArray = array();
if (isset($this->params['named']['page']) && !empty($this->params['named']['page'])) {
    $replaceArray[] = '/page:'.$this->params['named']['page'];
}

if (isset($this->params['named']['listCount']) && !empty($this->params['named']['listCount'])) {
    $replaceArray[] = '/listCount:'.$this->params['named']['listCount'];
}
?>
<div class="pl-5 pr-5 pt-15">
    <div class="col-sm-6 form-group">
        <div class="table_list_count">
            <label>Show 
                <select name="basic-table_length" aria-controls="basic-table" class="form-control input-xs select" onchange="window.location.href='<?php echo str_replace($replaceArray, "", $pageURL); ?>/listCount:'+this.value">
                <option value="10" <?php if ($this->Session->read('tableListCount') == '10') { echo 'selected'; } ?>>10</option>
                <option value="25" <?php if ($this->Session->read('tableListCount') == '25') { echo 'selected'; } ?>>25</option>
                <option value="50" <?php if ($this->Session->read('tableListCount') == '50') { echo 'selected'; } ?>>50</option>
                <option value="100" <?php if ($this->Session->read('tableListCount') == '100') { echo 'selected'; } ?>>100</option>
                <option value="500" <?php if ($this->Session->read('tableListCount') == '500') { echo 'selected'; } ?>>500</option>
            </select> entries
            </label>
        </div>
    </div>
    <?php
    //BOC: added export button only for Survey -> reportedChildrenList page (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)
    if($this->params['controller'] == 'survey' && $this->params['action'] == 'reportedChildrenList'){?>
    <div class="text-right mb-5 mt-5 mr-10">
        <a href="#" class="btn btn-warning" data-toggle = "modal" data-target = "#reported_child_export_type"><i class="icon-file-spreadsheet"></i> Export</a>
    </div>
    <?php 
    //EOC: added export button only for Survey -> reportedChildrenList page (by Saurav Choudhary : saurav.chaudhary@velsof.com; Task ID : 121681)
    }?>
</div>

