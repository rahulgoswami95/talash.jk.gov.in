<div class="row p-15">
    <div class="col-sm-5">
        <div class="table_entries" role="status" aria-live="polite" ><?php echo $this->Paginator->counter(array(    'format' => 'Showing %start% to %end% of %count% entries')); ?></div>
    </div>
    <div class="col-sm-7">
        <div class="table_pagination">
            <ul class="pagination">
            <?php echo $this->Paginator->prev( __('Previous'), array('disabledTag' => 'a', 'tag'=>'li', 'class' => 'paginate_button previous')); ?>
                    <?php echo $this->Paginator->numbers(array('currentTag' => 'a', 'separator' => '', 'currentClass' => 'active', 'tag'=>'li', 'class' => 'paginate_button'));?>
                    <?php echo $this->Paginator->next(__('Next'), array('disabledTag' => 'a', 'tag'=>'li', 'class' => 'paginate_button next'));?>
            </ul>
        </div>
    </div>
</div>