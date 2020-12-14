<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Prabhat Kumar
 */
class OoscNotificationAlert extends AppModel {
    public $name = 'OoscNotificationAlert';    
    public $primaryKey = 'ona_id';
    public $validate = array();
    
    /*
     * Function definition to get all notifications
     */
    public function getAll() {
        return $this->find("all", array("order" => array("ona_id desc")));
    }
    
    /*
     * Function definition to get recent 5 notifications
     */
    public function getRecentNotifications($notificationCount, $userID) {
        if (isset($notificationCount) && is_numeric($notificationCount) != '' && is_numeric($notificationCount) > 0 && !empty($userID)) {
            return $this->find("all", array("conditions" => array("ona_user_id" => (int)$userID, "ona_is_important" => 1), "order" => array("ona_id desc"), "limit" => (int)$notificationCount));
        }
    }
    
    /*
     * Function to count notifications
     */
    public function getCount($type, $userID, $otherCount = '') {
        if (isset($type) && is_numeric($type) != '' && !empty($userID)) {
            if (isset($otherCount) && !empty($otherCount)) {
                return $this->find("count", array("conditions" => array("ona_status" => (int)$type, "ona_user_id" => (int)$userID, "ona_is_important" => 0)));
            } else {
                return $this->find("count", array("conditions" => array("ona_status" => (int)$type, "ona_user_id" => (int)$userID, "ona_is_important" => 1)));
            }
        }
    }
    
    /*
     * Function definition to mark status read/unread
     */
    public function updateStatus($id, $type) {
        if (isset($id) && !empty($id) && isset($type) && is_numeric($type) != '') {
            $this->updateAll(array("ona_status" => (int)$type), array("ona_id" => (int)$id));
        }
    }
    
    /*
     * Function definition to mark status read/unread of all for a user
     */
    public function updateStatusforAll($id) {
        if (isset($id) && !empty($id)) {
            $this->updateAll(array("ona_status" => (int)1), array("ona_user_id" => (int)$id));
        }
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getNotificationCountForUser
     * PURPOSE: This function will fetch the all the notification for a user.
     * DESCRIPTION:
     *  
     * PARAMETERS:
     *  1. $userID - Id of the User for which we want to fetch the data.
     *  2. $ona_status - array(0, 1) (it will fetch all Notification count) [default value]
     *                 - 0 (it will fetch only Unread Notification count)
     *                 - 1 (it will fetch only Read Notification count)
     * RETURN VALUES:
     *  1. $notification_count - count of notification for a user
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 30-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getNotificationCountForUser($userID = 0, $ona_status = array(0, 1)) {
        $notification_count = 0;
        if (is_numeric($userID) != '' && !empty($userID)) {
            /*
                SELECT
                    COUNT(*) AS `count`
                FROM
                    `oosc_delhi`.`oosc_notification_alerts` AS `OoscNotificationAlert`
                WHERE
                    `ona_user_id` = 1 AND `ona_status` IN('0', '1')
             */
            $notification_count = $this->find("count", array(
                                            "conditions" => array(
                                                "ona_user_id" => (int)$userID,
                                                "ona_status" => $ona_status
                                            )
                                        )
                                    );
        }
        return $notification_count;
    }
    /* End:
     * Function Name: getNotificationCountForUser
     * PM ID: 119818
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getAllRecentNotifications
     * PURPOSE: This function will fetch the all the notification for a user in the recent order (means latest notification on top).
     * PARAMETERS:
     *  1. $userID - Id of the User for which we want to fetch the data.
     *  2. $select_fields - Required column name of the table. If we want to fetch all the columns then just need to pass the empty array.
     *  3. $offset - This field is for pagination. If pagination required then need to calculate the offset = ($page_number - 1) * $notificationCount
     *  4. $notificationCount - This field is for pagination. If pagination required then need to pass the limit of per-page-result.
     * RETURN VALUES:
     *  1. array of details
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 31-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getAllRecentNotifications($userID, $select_fields = array(), $offset = 0, $notificationCount) {
        /*
            SELECT
                `OoscNotificationAlert`.`ona_id` AS `id`,
                `OoscNotificationAlert`.`ona_notification_content` AS `message`,
                `OoscNotificationAlert`.`ona_status` AS `read_by_user`
            FROM
                `oosc_delhi`.`oosc_notification_alerts` AS `OoscNotificationAlert`
            WHERE
                `ona_user_id` = 1
            ORDER BY `ona_id` DESC
            LIMIT 2, 2
         */
        $notifications = $this->find("all", 
                array(
                    "fields" => $select_fields,
                    "conditions" => array(
                        "ona_user_id" => (int)$userID
                    ), 
                    "order" => array("ona_id desc"), 
                    "limit" => (int)$notificationCount, 
                    "offset" => (int)$offset
                )
            );
        return $notifications;
    }
    /* End:
     * Function Name: getAllRecentNotifications
     * PM ID: 119818
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: validateNotificationAlertIdExistForUser
     * PURPOSE: This function will confirm that notification id is exist for the user id or not.
     * PARAMETERS:
     *  1. $id - Primary key of oosc_notification_alerts table.
     *  2. $userID - User Id
     * RETURN VALUES:
     *  1. array of details
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 31-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function validateNotificationAlertIdExistForUser($id = 0, $userID = 0) {
        $return_details = array();
        if ((int)$id > 0 && (int)$userID > 0) {
            /*
                SELECT
                    `OoscNotificationAlert`.`ona_id`
                FROM
                    `oosc_delhi`.`oosc_notification_alerts` AS `OoscNotificationAlert`
                WHERE
                    `ona_id` = 1 
                    AND `ona_user_id` = 1
                LIMIT 1
             */
            $return_details = $this->find('first', 
                                    array(
                                        'fields' => array('OoscNotificationAlert.ona_id'),
                                        'conditions' => array(
                                            'ona_id' => (int) $id,
                                            'ona_user_id' => (int)$userID
                                        ),
                                    )
                                );
        }
        return $return_details;
    }
    /* End:
     * Function Name: validateNotificationAlertIdExistForUser
     * PM ID: 119818
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: saveNotificationAlert
     * PURPOSE: This function will save the notification for the passed users.
     * PARAMETERS:
     *  1. $is_important - This value is decide by the oosc_notifications table
     *  2. $users - All the user ids for which we want to show same notification.
     *  3. $redirectURL
     *  4. $notification_content -  Notification which will be shown to the users.
     * RETURN VALUES:
     *   1. success/error
     * CALLED FROM:
     *   1. \app\Controller\SurveyController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 10-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function saveNotificationAlert($is_important = 1 /*yes*/, $users = array(), $redirectURL = '', $notification_content = '') {
        if (!empty($users) && count($users) > 0 && !empty($notification_content)) {
            foreach ($users as $user_id) {
                $data = array();
                $data['OoscNotificationAlert'] = array(
                    'ona_user_id' => $user_id,
                    'ona_notification_content' => $notification_content,
                    'ona_redirect_url' => $redirectURL,
                    'ona_date_added' => date("Y-m-d H:i:s"),
                    'ona_is_important' => $is_important
                );
                $this->create();
                $this->save($data);
            }
            return true;
        }
        return false;
    }
    /* End:
     * Function Name: saveNotificationAlert
     * PM ID: 119820
     */
}
?>