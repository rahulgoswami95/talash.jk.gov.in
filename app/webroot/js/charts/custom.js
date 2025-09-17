/* ------------------------------------------------------------------------------
 *
 *  # Google Visualization - columns
 *
 *  Google Visualization column chart demonstration
 *
 *  Version: 1.0
 *  Latest update: August 1, 2015
 *
 * ---------------------------------------------------------------------------- */


// Column chart
// ------------------------------

// Initialize chart
google.load("visualization", "1", {packages:["corechart"]});
google.setOnLoadCallback(drawColumn);
google.setOnLoadCallback(drawColumnStacked);
google.setOnLoadCallback(drawPie3d);
google.setOnLoadCallback(drawExploded3d);
google.setOnLoadCallback(drawCombo);
google.setOnLoadCallback(drawCombo1);

// Chart settings
function drawColumn() {

    // Data
    var data = google.visualization.arrayToDataTable([
        ['Year', 'Total Case', { role: 'annotation' }, 'Case Pending', { role: 'annotation' }],
        ['Company 1',  1100, 1100, 980, 980],
	['Company 2',  900, 900, 650, 650],
	['Company 3',  800, 800, 700, 700],
	['Company 4',  1000, 1000, 780, 780],
	['Company 5',  1200, 1200, 450, 450],
        ['Company 6',  1100, 1100, 500, 500],
        ['Company 7',  1170, 1170, 460, 460],
        ['Company 8',  1120, 1120, 660, 660],
        ['Company 9',  1030, 1030, 540, 540],
        ['Company 10',  730, 730, 340, 340]
    ]);


    // Options
    var options_column = {
        fontName: 'Roboto',
        height: 400,
        fontSize: 12,
        chartArea: {
            left: '10%',
            bottom: '10%',
            width: '100%',
            height: 350
        },
        tooltip: {
            textStyle: {
                fontName: 'Roboto',
                fontSize: 13
            }
        },
        vAxis: {
            title: 'Case Count',
            titleTextStyle: {
                fontSize: 13,
                italic: false
            },
            gridlines:{
                color: '#e5e5e5',
                count: 10
            },
            minValue: 0
        },
        hAxis: {
            direction: -1, 
            slantedText: true, 
            slantedTextAngle: 15
        },
        legend: {
            position: 'top',
            alignment: 'center',
            textStyle: {
                fontSize: 12
            }
        }
    };

    // Draw chart
    var column = new google.visualization.ColumnChart($('#google-column')[0]);
    column.draw(data, options_column);
}

//=================================================================

// Stacked columns
// -----------------------------


// Chart settings
function drawColumnStacked() {

    // Data
//    var data = google.visualization.arrayToDataTable([
//        ['Year', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ],
//        ['2008', 200, 300, 350, 400, 450, 300, 100, 400, 340, 230, 340, 550],
//        ['2009', 140, 200, 250, 300, 480, 300, 140, 240, 335, 600, 230, 540],
//        ['2010', 100, 240, 200, 320, 180, 500, 600, 230, 220, 540, 350, 560],
//        ['2011', 150, 250, 300, 350, 200, 150, 230, 260, 340, 370, 450, 480],
//        ['2012', 160, 220, 230, 300, 160, 90, 150, 180, 550, 530, 320, 230],
//        ['2013', 120, 260, 200, 400, 200, 300, 220, 280, 475, 530, 245, 190],
//        ['2014', 150, 250, 300, 350, 200, 150, 230, 260, 340, 370, 450, 480],
//        ['2015', 160, 220, 230, 300, 160, 90, 150, 180, 550, 530, 320, 230],
//        ['2016', 120, 260, 200, 400, 200, 300, 220, 280, 475, 530, 245, 190],
//	['2017', 160, 220, 230, 300, 160, 90, 150, 180, 550, 530, 320, 230]
//    ]);

//    var data = google.visualization.arrayToDataTable([
//        ['Year', 'Jan', { role: 'annotation' }, 'Feb', { role: 'annotation' }, 'Mar', { role: 'annotation' }, 'Apr', { role: 'annotation' }, 'May', { role: 'annotation' }, 'Jun', { role: 'annotation' }, 'Jul', { role: 'annotation' }, 'Aug', { role: 'annotation' }, 'Sep', { role: 'annotation' }, 'Oct', { role: 'annotation' }, 'Nov', { role: 'annotation' }, 'Dec', { role: 'annotation' } ],
//        ['2008', 200, 200, 300, 300, 350, 350, 400, 400, 450, 450, 300, 300, 100, 100, 400, 400, 340, 340, 230, 230, 340, 340, 550, 550],
//        ['2009', 140, 140, 200, 200, 250, 250, 300, 300, 480, 480, 300, 300, 140, 140, 240, 240, 335, 335, 600, 600, 230, 230, 540, 540],
//        ['2010', 100, 100, 240, 240, 200, 200, 320, 320, 180, 180, 500, 500, 600, 600, 230, 230, 220, 220, 540, 540, 350, 350, 560, 560],
//        ['2011', 150, 150, 250, 250, 300, 300, 350, 350, 200, 200, 150, 150, 230, 230, 260, 260, 340, 340, 370, 370, 450, 450, 480, 480],
//        ['2012', 160, 160, 220, 220, 230, 230, 300, 300, 160, 160, 90, 90, 150, 150, 180, 180, 550, 550, 530, 530, 320, 320, 230, 230],
//        ['2013', 120, 120, 260, 260, 200, 200, 400, 400, 200, 200, 300, 300, 220, 220, 280, 280, 475, 475, 530, 530, 245, 245, 190, 190],
//        ['2014', 150, 150, 250, 250, 300, 300, 350, 350, 200, 200, 150, 150, 230, 230, 260, 260, 340, 340, 370, 370, 450, 450, 480, 480],
//        ['2015', 160, 160, 220, 220, 230, 230, 300, 300, 160, 160, 90, 90, 150, 150, 180, 180, 550, 550, 530, 530, 320, 320, 230, 230],
//        ['2016', 120, 120, 260, 260, 200, 200, 400, 400, 200, 200, 300, 300, 220, 220, 280, 280, 475, 475, 530, 530, 245, 245, 190, 190],
//	['2017', 160, 160, 220, 220, 230, 230, 300, 300, 160, 160, 90, 90, 150, 150, 180, 180, 550, 550, 530, 530, 320, 320, 230, 230],
//    ]);
    
    var data = google.visualization.arrayToDataTable([
        ['Year', 'Jan-Mar', { role: 'annotation' }, 'Apr-Jun', { role: 'annotation' }, 'Jul-Sep', { role: 'annotation' }, 'Oct-Dec', { role: 'annotation' }],
        ['2008', 200, 200, 300, 300, 350, 350, 400, 400],
        ['2009', 140, 140, 200, 200, 250, 250, 300, 300],
        ['2010', 100, 100, 240, 240, 200, 200, 320, 320],
        ['2011', 150, 150, 250, 250, 300, 300, 350, 350],
        ['2012', 160, 160, 220, 220, 230, 230, 300, 300],
        ['2013', 120, 120, 260, 260, 200, 200, 400, 400],
        ['2014', 150, 150, 250, 250, 300, 300, 350, 350],
        ['2015', 160, 160, 220, 220, 230, 230, 300, 300],
        ['2016', 120, 120, 260, 260, 200, 200, 400, 400],
	['2017', 160, 160, 220, 220, 230, 230, 300, 300]
    ]);


    // Options
    var options_column_stacked = {
        fontName: 'Roboto',
        height: 400,
        fontSize: 12,
        chartArea: {
            left: '10%',
            width: '100%',
            height: 350
        },
        isStacked: true,
        tooltip: {
            textStyle: {
                fontName: 'Roboto',
                fontSize: 13
            }
        },
        vAxis: {
            title: 'Case Count',
            titleTextStyle: {
                fontSize: 13,
                italic: false
            },
            gridlines:{
                color: '#e5e5e5',
                count: 10
            },
            minValue: 0
        },
        legend: {
            position: 'top',
            alignment: 'center',
            textStyle: {
                fontSize: 12
            }
        }
    };

    // Draw chart
    var column_stacked = new google.visualization.ColumnChart($('#google-column-stacked')[0]);
    column_stacked.draw(data, options_column_stacked);
}

// Chart settings
function drawPie3d() {

    // Data
    var data = google.visualization.arrayToDataTable([
        ['Team', 'Total Cases'],
        ['Team 1',     2000],
        ['Team 2',      1500],
        ['Team 3',  1250],
        ['Team 4', 1850]
    ]);


    // Options
    var options_pie_3d = {
        fontName: 'Roboto',
        is3D: true,
        height: 300,
        width: 540,
        chartArea: {
            left: 50,
            width: '95%',
            height: '95%'
        }
    };


    // Instantiate and draw our chart, passing in some options.
    var pie_3d = new google.visualization.PieChart($('#google-pie-3d')[0]);
    pie_3d.draw(data, options_pie_3d);
}

function drawExploded3d() {

    // Data
    var data = google.visualization.arrayToDataTable([
        ['Surveyor', 'Total Cases'],
        ['Surveyor 1', 13],
        ['Surveyor 2', 83],
        ['Surveyor 3', 46],
        ['Surveyor 4', 90],
        ['Surveyor 5', 38],
        ['Surveyor 6', 20],
        ['Surveyor 7', 33],
        ['Surveyor 8', 72],
        ['Surveyor 9', 33],
        ['Surveyor 10', 29]
    ]);


    // Options
    var options = {
        fontName: 'Roboto',
        height: 300,
        width: 540,
        chartArea: {
            left: 50,
            width: '95%',
            height: '95%'
        },
        is3D: true,
        pieSliceText: 'label',
        slices: {  
            2: {offset: 0.15},
            8: {offset: 0.1}
        }
    };


    // Instantiate and draw our chart, passing in some options.
    var pie_3d_exploded = new google.visualization.PieChart($('#google-3d-exploded')[0]);
    pie_3d_exploded.draw(data, options);
}

function drawCombo() {

    // Data
    var data = google.visualization.arrayToDataTable([
        ['Month', 'Fee', { role: 'annotation' }, 'Average', { role: 'annotation' }],
        ['Jan',  165000, 165000, 13750, 13750],
        ['Feb',  135000, 135000, 11250, 11250],
        ['Mar',  157000, 157000, 13083, 13083],
        ['Apr',  139000, 139000, 11583, 11583],
        ['May',  136000, 136000, 11333, 11333],
        ['Jun',  135000, 135000, 11250, 11250],
        ['Jul',  157000, 157000, 13083, 13083],
        ['Aug',  139000, 139000, 11583, 11583],
        ['Sep',  136000, 136000, 11333, 11333],
        ['Oct',  135000, 135000, 11250, 11250],
        ['Nov',  157000, 157000, 13083, 13083],
        ['Dec',  139000, 139000, 11583, 11583]
    ]);


    // Options
    var options_combo = {
        fontName: 'Roboto',
        height: 400,
        fontSize: 12,
        chartArea: {
            left: '10%',
            width: '90%',
            height: 350
        },
        seriesType: "bars",
        series: {
            1: {
                type: "line",
                pointSize: 1
            }
        },
        tooltip: {
            textStyle: {
                fontName: 'Roboto',
                fontSize: 13
            }
        },
        vAxis: {
            gridlines:{
                color: '#e5e5e5',
                count: 10
            },
            minValue: 0
        },
        legend: {
            position: 'top',
            alignment: 'center',
            textStyle: {
                fontSize: 12
            }
        }
    };

    // Draw chart
    var combo = new google.visualization.ComboChart($('#google-combo')[0]);
    combo.draw(data, options_combo);
}

function drawCombo1() {

    // Data
    var data = google.visualization.arrayToDataTable([
        ['Month', 'Expense', { role: 'annotation' }, 'Tax', { role: 'annotation' }, 'Expense Line'],
        ['Jan',  20500, 20500, 2000, 2000, 20500],
        ['Feb',  10500, 10500, 3000, 3000, 10500],
        ['Mar',  11700, 11700, 2200, 2200, 11700],
        ['Apr',  18900, 18900, 2300, 2300, 18900],
        ['May',  12600, 12600, 3500, 3500, 12600],
        ['Jun',  11500, 11500, 2100, 2100, 11500],
        ['Jul',  16700, 16700, 1500, 1500, 16700],
        ['Aug',  13900, 13900, 3400, 3400, 13900],
        ['Sep',  17600, 17600, 2200, 2200, 17600],
        ['Oct',  13500, 13500, 1900, 1900, 13500],
        ['Nov',  19700, 19700, 3100, 3100, 19700],
        ['Dec',  10900, 10900, 1200, 1200, 10900]
    ]);


    // Options
    var options_combo = {
        fontName: 'Roboto',
        height: 400,
        fontSize: 12,
        chartArea: {
            left: '10%',
            width: '90%',
            height: 350
        },
        seriesType: "bars",
        series: {
            2: {
                type: "line",
                pointSize: 2
            }
        },
        tooltip: {
            textStyle: {
                fontName: 'Roboto',
                fontSize: 13
            }
        },
        vAxis: {
            gridlines:{
                color: '#e5e5e5',
                count: 10
            },
            minValue: 0
        },
        legend: {
            position: 'top',
            alignment: 'center',
            textStyle: {
                fontSize: 12
            }
        }
    };

    // Draw chart
    var combo = new google.visualization.ComboChart($('#google-combo1')[0]);
    combo.draw(data, options_combo);
}

// Resize chart
// ------------------------------

$(function () {

    // Resize chart on sidebar width change and window resize
    $(window).on('resize', resize);
    $(".sidebar-control").on('click', resize);

    // Resize function
    function resize() {
        drawColumn();
	drawColumnStacked();
	drawCombo();
	drawCombo1();
    }
});
