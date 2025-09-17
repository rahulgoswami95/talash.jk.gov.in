<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                    echo $this->Form->create('OoscUserPermission', array("id" => "edit_permissions"));
                ?>
                    <div class="col-md-12">
                        <?php
                        //debug($accessPermissionsList);die;
                        $user_permissions_list =array();
                        foreach ($user_permission as $permission){
                            $user_permissions_list[] = $permission['OoscUserPermission']['oup_permission_id'];
                        }
                        //debug($user_permissions_list);die;
                        $user_type_options = array();
                        if(isset($user_typer_details)){
                            foreach($user_typer_details as $user_type_detail){
                                  $user_type_options[$user_type_detail['OoscUserType']['out_id']] = $user_type_detail['OoscUserType']['out_user_type'];
                            }
                        }
                        // User Type //
                        echo $this->Form->input(
                                'user_type', 
                                array(
                                    'options' => $user_type_options, 
                                    'class' => 'form-control', 
                                    'id' => 'user_type', 
                                    'label' => 'User Type <span class="text-danger"> *</span>', 
                                    'div' => array('class' => 'form-group'), 
                                    'data-rule-mandatory' => 'true', 
                                    'value' => $user_type_id,
                                    'disabled'=> true,
                                    'empty' => 'Select User Type',
                                    'onchange' => 'switch_permission_section(\''.$this->Html->Url(array('controller' => 'users', 'action' => 'editPermissions', 'edit')).'\', this.value)'
                                )
                            );
                            echo $this->Form->input('user_type', 
                                    array(
                                        'type' => 'hidden', 
                                        'value' => $user_type_id
                                    )
                            );
                    ?> 
                    </div>                                              
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="permissions" class="text-semibold">Access Permissions <span class="text-danger">*</span></label>
                            <div class="row pl-md">
                                <div class="col-sm-4">
                                    <div class="checkbox-custom checkbox-inline checkbox-primary">                                        
                                        <?php
                                            echo $this->Form->checkbox('selectall', array('hiddenField' => false,'id'=>'selectall', 'onclick' => 'selectAll();'));
                                        ?> 
                                        <label class="check text-bold" for="selectall">Select All</label>
                                    </div>
                                </div>
                            </div>
                            <?php
                                if (isset($accessPermissionGroups) && !empty($accessPermissionGroups)) {
                                    foreach ($accessPermissionGroups as $accessPermissionGroup) {
                                        echo "<p class='text-bold text-italic mt-15'>".$accessPermissionGroup['OoscAccessPermission']['oap_group']."</p>";
                                        ?>
                                        <div class="row">
                                            <div class="form-group">
                                    <?php
                                        if (isset($accessPermissionsList) && !empty($accessPermissionsList)) {
                                            foreach ($accessPermissionsList[$accessPermissionGroup['OoscAccessPermission']['oap_group']] as $accessPermission) {
                                                if (isset($user_permission_details['OoscUserPermission']['permissions']) && !empty($user_permission_details['OoscUserPermission']['permissions'])) {
                                                    $access_permissions = $user_permission_details['OoscUserPermission']['permissions'];
                                                } else {
                                                    $access_permissions = array();
                                                }
                                                
                                                ?>
                                                <div class="col-sm-4 no-margin-top">
                                                    <div class="checkbox-custom checkbox-inline checkbox-primary">
                                                        <input type="checkbox" id="permission_<?php echo $accessPermission['id']; ?>" name="permissions[]" value="<?php echo $accessPermission['id']; ?>" <?php if (in_array($accessPermission['id'], $access_permissions)) { echo 'checked'; } ?>>
                                                        <label class="check" for="permission_<?php echo $accessPermission['id']; ?>"><?php echo $accessPermission['name']; ?></label>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                         ?>
                                            </div>
                                        </div>
                                    <?php  
                                    }
                                    
                                             
                                } else {
                                    echo $norecord;
                                }  
                                ?>
                            <!--
                            <p class="text-bold text-italic mt-15">  Clients</p>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            if(in_array(1,$user_permissions_list)){
                                              echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_1','value'=>'1','checked' =>'checked'));
                                            
                                            }else{
                                                  echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_1','value'=>'1'));
                                            
                                            }
                                              ?> 
                                            <label class="check" for="permission_1">Add   Client</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            if(in_array(2,$user_permissions_list)){
                                                  echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_2','value'=>'2','checked' =>'checked'));
                                            
                                            }else{
                                                    echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_2','value'=>'2'));
                                           
                                            }
                                             ?> 
                                            <label class="check" for="permission_2">Edit   Client</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            if(in_array(3,$user_permissions_list)){
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_3','value'=>'3','checked' =>'checked'));
                                            }else{
                                                 echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_3','value'=>'3'));
                                            }
                                               ?> 
                                            <label class="check" for="permission_3">Add   Client Office</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            -->
                            <!--
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            if(in_array(4,$user_permissions_list)){
                                              echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_4','value'=>'4','checked'=>'checked'));
                                            }else{
                                                 echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_4','value'=>'4'));
                                            }
                                            ?> 
                                            <label class="check" for="edit_pisla_client_office">Edit   Client Office</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            
                                            if(in_array(5,$user_permissions_list)){
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_5','value'=>'5','checked'=>'checked'));
                                            }else{
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_5','value'=>'5'));
                                            }
                                             ?> 
                                            <label class="check" for="add_pisla_client_type">Add   Client Type</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            
                                            if(in_array(6,$user_permissions_list)){
                                               echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_6','value'=>'6','checked'=>'checked'));
                                            }else{
                                                  echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_6','value'=>'6'));
                                            }
                                               ?> 
                                            <label class="check" for="edit_pisla_client_type">Edit   Client Type</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            -->
                            <!--
                            <p class="text-bold text-italic mt-15">Teams</p>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            if(in_array(7,$user_permissions_list)){
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_7','value'=>'7','checked'=>'checked'));
                                            }else{
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_7','value'=>'7'));
                                            }
                                            ?> 
                                            <label class="check" for="permission_7">Add Team</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 no-margin-top">
                                        <div class="checkbox-custom checkbox-inline checkbox-primary">
                                            <?php
                                            if(in_array(8,$user_permissions_list)){
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_8','value'=>'8','checked'=>'checked'));
                                            }else{
                                                echo $this->Form->checkbox('OoscUserPermission', array('name'=>'permission[]','hiddenField' => false,'id'=>'permission_8','value'=>'8'));
                                           }
                                            ?> 
                                            <label class="check" for="permission_8">Edit Team</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            -->
                        </div>                                       
                        <?php
                            echo $this->Form->submit(
                                            'Submit', 
                                            array('div' => array('class'=>'form-group text-center mt-lg'),'class' => 'btn btn-primary')
                                    );
                            echo $this->Form->end();
                        ?>
                    </div>
            </div>
        </div>
    </div>
</div>
