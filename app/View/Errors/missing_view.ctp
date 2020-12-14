<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       Cake.View.Errors
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
?>
<div class="row">
<div class="col-sm-8 col-sm-offset-2">
    <div class="panel mt-xlg">
        <div class="panel-content text-center">
            <h2 class="error-name"> Missing View</h2>
            <br>
            <p><?php echo __d('cake_dev', 'The view for %1$s%2$s was not found.', '<em>' . h(Inflector::camelize($this->request->controller)) . 'Controller::</em>', '<em>' . h($this->request->action) . '()</em>'); ?></p>
            <p><?php echo __d('cake_dev', 'Confirm you have created the file: %s', h($file)); ?> in one of the following paths:</p>
            <p>
                <?php
                $paths = $this->_paths($this->plugin);
                foreach ($paths as $path):
                    if (strpos($path, CORE_PATH) !== false) {
                        continue;
                    }
                    echo sprintf('<li>%s%s</li>', h($path), h($file));
                endforeach;
                ?>
            </p>
            <div class="row mt-10 mb-15">
                <div class="col-sm-6  col-sm-offset-3">
                    <button class="btn btn-sm btn-darker-2 btn-block" onclick="history.back();">Previous page</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
