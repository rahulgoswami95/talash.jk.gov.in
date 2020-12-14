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
            <h2 class="error-name"> Missing Database Connection</h2>
            <br>
            <p><?php echo __d('cake_dev', 'A Database connection using "%s" was missing or unable to connect.', h($class)); ?></p>
            <?php if (isset($message)): ?>
            <p><?php echo __d('cake_dev', 'The database server returned this error: %s', h($message)); ?></p>
            <?php endif; ?>
            <?php if (!$enabled) : ?>
            <p><?php echo __d('cake_dev', '%s driver is NOT enabled', h($class)); ?></p>
            <?php endif; ?>
            <div class="row mt-10 mb-15">
                <div class="col-sm-6  col-sm-offset-3">
                    <button class="btn btn-sm btn-darker-2 btn-block" onclick="history.back();">Previous page</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
