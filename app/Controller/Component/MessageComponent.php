<?php
/*
 * Date: 07/01/2019
 * File: MessageComponent.php
 * Message Component
 * Author - Harsh Agarwal
 * Description - Component to retrieve messages from DB Table with Code
 */
class MessageComponent extends Component {

    function getMessage($code, $showCode = false) {
        
        //Import Message Model & Create Model Object
        App::import("model", "OoscMessage");
        $this->OoscMessage = new OoscMessage();
        
        //Get Message from DB Table
        $message = $this->OoscMessage->find("first", array("conditions" => array("om_code" => (int)$code)));       
        if ($message) {
            if ($showCode) {
                return "#" . $code . " - " . $message["OoscMessage"]["om_message"];
            } else {
                return $message["OoscMessage"]["om_message"];
            }
        }
    }
}
?>