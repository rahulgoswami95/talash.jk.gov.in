
<?php 
if ($this->Session->read('pnotify')) {
    if ($this->Session->check('message') && $this->Session->check('message_type')) {
        $class = '';
        $message_type = '';
        if ($this->Session->read('message_type') == 'danger') {
            $class = 'stack-bottom-right bg-danger';
            $message_type = 'Error';
        } else if ($this->Session->read('message_type') == 'success') {
            $class = 'stack-bottom-right bg-success';
            $message_type = 'Success';
        }
    ?>
    <script>
        function notification() {
            new PNotify({
                title: '<?php echo ucwords($message_type); ?>',
                text: '<?php echo $this->Session->read('message'); ?>',
                type: '<?php echo $this->Session->read('message_type'); ?>',
                addclass: '<?php echo $class; ?>'
            });
        }
        notification();
    </script>
    <?php 
        $this->Session->delete('message');
        $this->Session->delete('message_type');
    } 
} else {
    ?>
    <div class="flash">
        <?php 
        echo $this->Session->flash('Message.flash'); 
        ?>
    </div>
    <?php
}
?>