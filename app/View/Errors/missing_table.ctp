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
            <h2 class="error-name"> Missing Database Table</h2>
            <br>
            <p><?php echo __d('cake_dev', 'Table %1$s for model %2$s was not found in datasource %3$s.', '<em>' . h($table) . '</em>', '<em>' . h($class) . '</em>', '<em>' . h($ds) . '</em>'); ?></p>
            <p><?php echo __d('cake_dev', 'Confirm you have created the file: %s', APP_DIR . DS . 'Config' . DS . 'database.php'); ?></p>
            <div class="row mt-10 mb-15">
                <div class="col-sm-6  col-sm-offset-3">
                    <button class="btn btn-sm btn-darker-2 btn-block" onclick="history.back();">Previous page</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
