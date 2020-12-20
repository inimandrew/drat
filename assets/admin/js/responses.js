$(document).ready(function () {
    'use strict';
    var base_url = $('meta[name="base_url"]').attr('content');

    $(".response_button").click(function (e) {
        $('.response_button').prop('disabled', true);
        var user = this.id;
        $('#'+user).html('<img src=' + base_url + '/assets/images/loading2.gif />&nbsp; Retrieving Responses').prop('disabled', true);

        $.ajax({
            url: base_url + "/admin/dashboard/responses/" + user,
            type: 'GET',
            dataType: "json",
            cache: false,

        }).done(function (data) {
            var responses = data.responses;

            $('#response_content').empty();
            jQuery.each(responses, function (i, val) {
                var tr = $('<tr></tr>');
                var question = $('<td></td>').text(val.question).addClass('question');
                var response = $('<td></td>').text(val.response).addClass('answer');
                $(tr).append(question, response);
                $(tr).appendTo('#response_content');
            });
                var score_td1 = $('<td></td>').text('Score').addClass('score');
                var score_td2 = $('<td></td>').text(data.score).addClass('score');
                $('<tr></tr>').append(score_td1,score_td2).appendTo('#response_content');
            $('.modal').modal('show');

            $('#'+user).html('View Responses').prop('disabled', false);
            $(".response_button").prop('disabled', false);

        }).fail(function (e){
            console.log('Error');
        });


    });

});
