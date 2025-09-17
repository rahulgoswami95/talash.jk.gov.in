<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscCluster', array('id' => 'add_cluster'));
                ?>
                <div class="form-group col-md-12">
                <?php  
                // Cluster ID
                if (isset($edit) && $edit) {
                    echo $this->Form->input("cluster_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($cluster_details['OoscCluster']['oc_id']) && !empty($cluster_details['OoscCluster']['oc_id']) ? $cluster_details['OoscCluster']['oc_id'] : '' ));
                    echo $this->Form->input("cluster_number", array('class' => 'form-control', 'id' => 'cluster_number', 'label' => 'Cluster ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max10' => 'true', 'data-rule-digit' => 'true','value'=> isset($cluster_details['OoscCluster']['oc_id']) && !empty($cluster_details['OoscCluster']['oc_id']) ? $cluster_details['OoscCluster']['oc_id'] : '', 'disabled' => true ));
                } else {
                    echo $this->Form->input("cluster_number", array('class' => 'form-control', 'id' => 'cluster_number', 'label' => 'Cluster ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max10' => 'true', 'data-rule-digit' => 'true','value'=> isset($cluster_details['OoscCluster']['oc_id']) && !empty($cluster_details['OoscCluster']['oc_id']) ? $cluster_details['OoscCluster']['oc_id'] : '' ));
                }
                    ?>
                </div>
                
                <?php  
                // Cluster Name
                if (isset($languages) && !empty($languages)) {
                    foreach ($languages as $language) {
                        echo '<div class="form-group col-md-12">';
                        echo $this->Form->input("cluster_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'id' => 'cluster_name_'.$language['OoscLanguage']['ol_id'], 'label' => 'Cluster Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($cluster_details['OoscCluster']['oc_cluster_name_'.$language['OoscLanguage']['ol_id']]) && !empty($cluster_details['OoscCluster']['oc_cluster_name_'.$language['OoscLanguage']['ol_id']]) ? $cluster_details['OoscCluster']['oc_cluster_name_'.$language['OoscLanguage']['ol_id']] : ''));
                        echo '</div>';
                    }
                }
                if (isset($cluster_name_error) && !empty($cluster_name_error)) { ?>
                    <div class="form-group col-md-12">
                        <label id="cluster_name-error" class="validation-error-label" for="cluster_name"><?php echo $cluster_name_error; ?></label>
                    </div>
                <?php  
                }
                ?>
               <?php
                echo $this->Form->submit(
                        'Submit', array('div' => array('class' => 'form-group col-md-12 text-center mt-lg'), 'class' => 'btn btn-primary')
                );
                echo $this->Form->end();
                ?>  
            </div>
        </div>
    </div>
</div>
