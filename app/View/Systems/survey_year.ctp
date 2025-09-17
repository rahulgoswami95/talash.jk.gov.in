<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('SurveyYear', array("id" => "survey_year"));
                ?>
                <div class="col-md-12">
                <?php
                // Survey Years
                $survey_year_options = array(
                                        '2020' => '2020',
                                        '2021' => '2021',
                                        '2022' => '2022',
                                        '2023' => '2023',
                                        '2024' => '2024',
                                        '2025' => '2025',
                                        '2026' => '2026',
                                        '2027' => '2027',
                                        '2028' => '2028',
                                        '2029' => '2029',
                                        '2030' => '2030'
                                    );
                echo $this->Form->input('survey_year_id', array(
                    'options' => $survey_year_options,
                    'class' => 'form-control select',
                    'label' => 'Survey Year <span class="text-danger"> *</span>',
                    'data-rule-mandatory' => 'true',
                    'div' => array('class' => 'form-group col-md-12'),
                    'value' => isset($survey_year_detail) && !empty($survey_year_detail) ? $survey_year_detail : ''
                    )
                );
                ?>
                </div>
                <div class="col-md-12">
                <?php
                // Submit Button
                echo $this->Form->submit(
                        'Submit', array('name'=>'submit','div' => array('class' => 'form-group text-center mt-lg'), 'class' => 'btn btn-primary','value'=>'Submit')
                );
                echo $this->Form->end();
                ?>
                </div>
            </div>
        </div>
    </div>
</div>