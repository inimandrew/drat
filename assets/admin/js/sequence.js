$(document).ready(function () {
    'use strict';
    var base_url = $('meta[name="base_url"]').attr('content');

    $("#question_id").click(function (e) {
        e.preventDefault();
        var question = $('select[name="question_id"]').val();
        displayOptions(question)

    });

    function displayOptions(question_id){
        $.ajax({
            url: base_url + "/admin/dashboard/options/"+question_id,
            type:'GET',
            dataType: "json",
            cache: false,

        }).done(function(data){
            var options = data;
                    $('#options').empty();
                    jQuery.each(options, function(i, val) {
                        var option = $('<option></option>').attr('value',i).addClass('form-control').text(val);
                        $(option).appendTo('#options');
                    });
           });
    }



});
