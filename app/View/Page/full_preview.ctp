<div class="row">
	<div class="col-md-12 form-group" >
		<div class="panel panel-flat border-top-success">
			<div class="panel-heading pl-10 pr-10 graphHeader">
				<h4 class="panel-title pull left"><?php echo $componentDetails['name']; ?></h4>
			</div>
			<div class="panel-body">
				<div class="chart-container">
					<div class="chart has-maximum-width" style="height:500px;" id="component"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
/* ------------------------------------------------------------------------------
 *
 *  # Echarts - columns and waterfalls
 *
 *  Columns and waterfalls chart configurations
 *
 *  Version: 1.0
 *  Latest update: August 1, 2015
 *
 * ---------------------------------------------------------------------------- */

$(function () {

    // Set paths
    // ------------------------------

    /*require.config({
        paths: {
            echarts: '<?php echo Configure::read('SITE_URL'); ?>/js/Plugins/visualization/echarts'
        }
    });*/


    // Configuration
    // ------------------------------

    /*require(
        [
            'echarts',
            'echarts/theme/limitless',
            'echarts/chart/bar',
            'echarts/chart/line',
            'echarts/chart/pie',
            'echarts/chart/funnel',
            'echarts/chart/chord'
        ],


        // Charts setup
        function (ec, limitless) {*/

			// Initialize charts
            // ------------------------------
            var component = echarts.init(document.getElementById('component'));
            
			component_options = {
				<?php echo $componentHTML; ?>
            };
			
            // Apply options
            // ------------------------------
            component.setOption(component_options);
			
	    
            // Resize charts
            // ------------------------------

            window.onresize = function () {
                setTimeout(function () {
					component.resize();
                }, 200);
            }
        /*}
    );*/
});
</script>