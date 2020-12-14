<?php
/**
 * Application model for CakePHP.
 *
 * This file is application-wide model file. You can put all
 * application-wide model-related methods here.
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Model
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Model', 'Model');

/**
 * Application model for Cake.
 *
 * Add your application-wide methods in the class below, your models
 * will inherit them.
 *
 * @package       app.Model
 */
class OoscUserPermission extends AppModel {
    
    public $name = 'OoscUserPermission';
    public $primaryKey = 'oup_id';    
    
    public $validate = array();
    public $belongsTo = array(
        'OoscUserType' => array(
            'className'     => 'OoscUserType',
            'foreignKey'    => 'oup_user_type_id'
        ),
        'OoscAccessPermission' => array(
            'className'     => 'OoscAccessPermission',
            'foreignKey'    => 'oup_permission_id'
        )
    );
    
    /*
     * Function to get permissions of selected user type
     */
    public function getPermissionsbyUserType($id) {
        if (isset($id) && !empty($id)) {
            return $this->find('all', array('conditions' => array('oup_user_type_id' => (int)$id)));
        }
    }
}
