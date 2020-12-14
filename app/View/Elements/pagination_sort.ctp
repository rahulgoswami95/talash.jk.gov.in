<?php echo $this->Paginator->sort($field,
        array('asc' => __('<span style="color:#333333;">'.$title.'</span>').'<i class="icon-arrow-down12" style="color:#000;"></i>',
              'desc' => __('<span style="color:#333333;">'.$title.'</span>').'<i class="icon-arrow-up12" style="color:#000;"></i>'
            ),
        array('escape' => false));
?>

