$(document).ready(function(){

	//*********Outgoing SMS Report**********//
	Highcharts.chart('container', {
	    chart: {
	        type: 'column',
	        spacingBottom: 25

	    },
	    title: {
	        text: 'Outgoing SMS Report'
	    },
	    credits: {
		      enabled: false
		  },
	    xAxis: {
	        categories: ['Jan,17', 'Feb,17', 'Mar,17', 'Apr,17', 'May,17']
	    },
	    yAxis: {
	        min: 0,
	        title: {
	            text: 'Number of SMS'
	        },
	        stackLabels: {
	            enabled: true,
	            style: {
	                fontWeight: 'bold',
	                color: (Highcharts.theme && Highcharts.theme.textColor) || 'gray'
	            }
	        }
	    },
	    legend: {
	        align: 'right',
	        x: -30,
	        verticalAlign: 'bottom',
	        y: 25,
	        floating: true,
	        backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || 'white',
	        borderColor: '#CCC',
	        ////borderWidth: 1,
	        shadow: false
	    },
	    tooltip: {
	        headerFormat: '<b>{point.x}</b><br/>',
	        pointFormat: '{series.name}: {point.y}<br/>Total:{point.stackTotal}k',
	        valueSuffix: ' K'
	    },
	    plotOptions: {
	        column: {
	            stacking: 'normal',
	            dataLabels: {
	                enabled: true,
	                color: (Highcharts.theme && Highcharts.theme.dataLabelsColor) || 'white'
	            }
	        }
	    },
	    series: [{
	        name: 'Masking',
	        color:'#1F618D',
	        data: [15000/1000, 13000/1000, 14000/1000, 17000/1000, 12000/1000]
	    },{
	        name: 'Bulk',
	        color:'#229954',
	        data: [17800/1000, 14900/1000, 19400/1000, 16200/1000, 15000/1000]
	    }, {
	        name: 'Failed',
	        color:'#A93226',
	        data: [700/1000, 120/1000, 1300/1000, 2100/100, 1000/1000]
	    }]
	});
	//*********End Outgoing SMS Report**********//

	//***********Outgoing Voice Report*************//
	Highcharts.chart('container1', {
	    chart: {
	        type: 'column',
	        spacingBottom: 25
	    },
	    title: {
	        text: 'Outgoing Voice Report'
	    },
	    credits: {
		      enabled: false
		  },
	    xAxis: {
	        categories: ['Jan,17', 'Feb,17', 'Mar,17', 'Apr,17', 'May,17']
	    },
	    yAxis: {
	        min: 0,
	        title: {
	            text: 'Number of BDT'
	        },
	        stackLabels: {
	            enabled: true,
	            style: {
	                fontWeight: 'bold',
	                color: (Highcharts.theme && Highcharts.theme.textColor) || 'gray'
	            }
	        }
	    },
	    legend: {
	        align: 'right',
	        x: -30,
	        verticalAlign: 'bottom',
	        y: 25,
	        floating: true,
	        backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || 'white',
	        borderColor: '#CCC',
	        //borderWidth: 1,
	        shadow: false
	    },
	    tooltip: {
	        headerFormat: '<b>{point.x}</b><br/>',
	        pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}k',
	        valueSuffix: ' K'
	    },
	    plotOptions: {
	        column: {
	            stacking: 'normal',
	            dataLabels: {
	                enabled: true,
	                color: (Highcharts.theme && Highcharts.theme.dataLabelsColor) || 'white'
	            }
	        }
	    },
	    series: [{
	        name: 'Success',
	        color:'#1F618D',
	        data: [15000/1000, 13000/1000, 14000/1000, 17000/1000, 12000/1000],

	    }, {
	        name: 'Failed',
	        color:'#A93226',
	        data: [700/1000, 120/1000, 1300/1000, 2100/1000, 1000/1000]
	    }]
	});

	//*********End Outgoing Voice Report**********//

	//***********Total belling Report*************//
	Highcharts.chart('container2', {
	    chart: {
	        type: 'column',
	        spacingBottom: 25
	    },
	    title: {
	        text: 'Total billing Report'
	    },
	    credits: {
		      enabled: false
		  },
	    xAxis: {
	        categories: ['Jan,17', 'Feb,17', 'Mar,17', 'Apr,17', 'May,17']
	    },
	    yAxis: {
	        min: 0,
	        title: {
	            text: 'Number of BDT'
	        },
	        stackLabels: {
	            enabled: true,
	            style: {
	                fontWeight: 'bold',
	                color: (Highcharts.theme && Highcharts.theme.textColor) || 'gray'
	            }
	        }
	    },
	    legend: {
	        align: 'right',
	        x: -30,
	        verticalAlign: 'bottom',
	        y: 25,
	        floating: true,
	        backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || 'white',
	        borderColor: '#CCC',
	        //borderWidth: 1,
	        shadow: false
	    },
	    tooltip: {
	        headerFormat: '<b>{point.x}</b><br/>',
	        pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}k',
	        valueSuffix: ' K'
	    },
	    plotOptions: {
	        column: {
	            stacking: 'normal',
	            dataLabels: {
	                enabled: true,
	                color: (Highcharts.theme && Highcharts.theme.dataLabelsColor) || 'white'
	            }
	        }
	    },
	    series: [{
	        name: 'SMS',
	        color:'#1F618D',
	        data: [15000/1000, 13000/1000, 14000/1000, 17000/1000, 12000/1000]
	    },{
	        name: 'Voice',
	        color:'#229954',
	        data: [17800/1000, 14900/1000, 19400/1000, 16200/1000, 15000/1000]
	    }]
	});

	//*********End Outgoing Voice Report**********//

	//***********Operator Wise Outgoing SMS Report*************//
	Highcharts.chart('container3', {
	    chart: {
	        type: 'column',
	        spacingBottom: 25
	    },
	    title: {
	        text: 'Operator Wise Outgoing SMS Report'
	    },
	    credits: {
		      enabled: false
		  },
	    xAxis: {
	        categories: ['Grameen Phone', 'Banglalink', 'Robi','Teletalk']
	    },
	    yAxis: {
	        min: 0,
	        title: {
	            text: 'Number of SMS'
	        },
	        stackLabels: {
	            enabled: true,
	            style: {
	                fontWeight: 'bold',
	                color: (Highcharts.theme && Highcharts.theme.textColor) || 'gray'
	            }
	        }
	    },
	    legend: {
	        align: 'right',
	        x: -30,
	        verticalAlign: 'bottom',
	        y: 25,
	        floating: true,
	        backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || 'white',
	        borderColor: '#CCC',
	        //borderWidth: 1,
	        shadow: false
	    },
	    tooltip: {
	        headerFormat: '<b>{point.x}</b><br/>',
	        pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}k',
	        valueSuffix: ' K'
	    },
	    plotOptions: {
	        column: {
	            stacking: 'normal',
	            dataLabels: {
	                enabled: true,
	                color: (Highcharts.theme && Highcharts.theme.dataLabelsColor) || 'white'
	            }
	        }
	    },
	    series: [{
	        name: 'Masking',
	        color:'#0B610B',
	        data: [15000/1000, 13000/1000, 14000/1000,12000/1000]
	    },{
	        name: 'Bulk',
	        color:'#D7DF01',
	        data: [17800/1000, 14900/1000, 19400/1000,15000/1000]
	    }, {
	        name: 'Failed',
	        color:'#C0392B',
	        data: [700/1000, 120/1000, 1300/1000,500/1000]
	    }]
	});

	//*********End Operator Wise Outgoing SMS Report**********//

	//***********Operator Wise Outgoing Voice Report*************//
	Highcharts.chart('container4', {
	    chart: {
	        type: 'column',
	        spacingBottom: 25
	    },
	    title: {
	        text: 'Operator Wise Outgoing Voice Report'
	    },
	    credits: {
		      enabled: false
		  },
	    xAxis: {
	        categories: ['Grameen Phone', 'Banglalink', 'Robi','Teletalk']
	    },
	    yAxis: {
	        min: 0,
	        title: {
	            text: 'Number of BDT'
	        },
	        stackLabels: {
	            enabled: true,
	            style: {
	                fontWeight: 'bold',
	                color: (Highcharts.theme && Highcharts.theme.textColor) || 'gray'
	            }
	        }
	    },
	    legend: {
	        align: 'right',
	        x: -30,
	        verticalAlign: 'bottom',
	        y: 25,
	        floating: true,
	        backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || 'white',
	        borderColor: '#CCC',
	        //borderWidth: 1,
	        shadow: false
	    },
	    tooltip: {
	        headerFormat: '<b>{point.x}</b><br/>',
	        pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}k',
	        valueSuffix: ' K'
	    },
	    plotOptions: {
	        column: {
	            stacking: 'normal',
	            dataLabels: {
	                enabled: true,
	                color: (Highcharts.theme && Highcharts.theme.dataLabelsColor) || 'white'
	            }
	        }
	    },
	    
	    series: [{
	        name: 'Masking',
	        color:'#0B610B',
	        data: [15000/1000, 13000/1000, 14000/1000,12000/1000]
	    },{
	        name: 'Bulk',
	        color:'#D7DF01',
	        data: [17800/1000, 14900/1000, 19400/1000,16500/1000]
	    }, {
	        name: 'Failed',
	        color:'#C0392B',
	        data: [700/1000, 120/1000, 1300/1000,350/1000]
	    }]
	});

	//*********End Operator Wise Outgoing Voice Report**********//

});


function but1(){
	$("#but1").css({"background-color": "#E7505A", "color": "#fff"});
	$("#but2").css({"background-color": "#fff", "color": "#000"});
	$("#but3").css({"background-color": "#fff", "color": "#000"});
	$("#but4").css({"background-color": "#fff", "color": "#000"});
	
}

function but2(){
	
	$("#but2").css({"background-color": "#E7505A", "color": "#fff"});
	$("#but1").css({"background-color": "#fff", "color": "#000"});
	$("#but3").css({"background-color": "#fff", "color": "#000"});
	$("#but4").css({"background-color": "#fff", "color": "#000"});
}
function but3(){
	
	$("#but3").css({"background-color": "#E7505A", "color": "#fff"});
	$("#but1").css({"background-color": "#fff", "color": "#000"});
	$("#but2").css({"background-color": "#fff", "color": "#000"});
	$("#but4").css({"background-color": "#fff", "color": "#000"});
}
function but4(){
	
	$("#but4").css({"background-color": "#E7505A", "color": "#fff"});
	$("#but1").css({"background-color": "#fff", "color": "#000"});
	$("#but2").css({"background-color": "#fff", "color": "#000"});
	$("#but3").css({"background-color": "#fff", "color": "#000"});
}