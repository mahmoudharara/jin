/*global $, jQuery, console, alert, prompt */
$(document).ready(function(){

    $('.navbar-toggler').click(function (e) {
        e.preventDefault();
        $('.sm-mo').css("opacity", 1).css("right", 0);
        $('.menu-overlay').fadeIn();
        $('body').css('overflow-y', 'hidden');
        $('.menu-overlay').click(function () {
            $('.sm-mo').css("opacity", 0).css("right", "-400px");
            $('.menu-overlay').fadeOut();
            $('body').css('overflow-y', 'scroll');
        });
    });

    $('.side-menu').css("min-height", $(window).height());
    $(window).resize(function(){
        $('.side-menu').css("min-height", $(window).height());
    });

    /*// For a pie chart مخطط الدائرة
    var ctx = document.getElementById("pieChart").getContext('2d');
    data = {
        datasets: [{
            data: [10, 20, 30],
            backgroundColor: [
                'red', 'yellow', 'blue'
            ]
        }],

        // These labels appear in the legend and in the tooltips when hovering different arcs
        labels: [
            'Red',
            'Yellow',
            'Blue'
        ]
    };

    var myPieChart = new Chart(ctx,{
        type: 'doughnut',
        data: data,
    });

    // مخطط الأيام اللي تحت في الصفحة الرئيسية
    var ctx1 = document.getElementById("barChart").getContext('2d');
    options = {
        scales: {
            xAxes: [{
                gridLines: {
                    offsetGridLines: true
                }
            }]
        }
    };
    data1 = {
        datasets: [{
            data: [40, 20, 30],
            backgroundColor: [
                'red', 'yellow', 'blue'
            ]
        }],

        // These labels appear in the legend and in the tooltips when hovering different arcs
        labels: [
            'Red',
            'Yellow',
            'Blue'
        ]
    };
    var myBarChart = new Chart(ctx1, {
        type: 'bar',
        data: data1,
        options: options
    });

    var ctx2 = document.getElementById("barChart").getContext('2d');
    options2 = {
        scales: {
            xAxes: [{
                gridLines: {
                    offsetGridLines: true
                }
            }]
        }
    };
    data2 = {
        datasets: [{
            data: [40, 20, 30],
            backgroundColor: [
                'red', 'yellow', 'blue'
            ]
        }],

        // These labels appear in the legend and in the tooltips when hovering different arcs
        labels: [
            'Red',
            'Yellow',
            'Blue'
        ]
    };
    var myBarChart2 = new Chart(ctx2, {
        type: 'bar',
        data: data2,
        options: options2
    });*/
});