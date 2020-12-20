$(document).ready(function () {
    'use strict';
    var base_url = $('meta[name="base_url"]').attr('content');
    var response = [];
    var checkbox_response = [];
    var backgrounds = {
        1: 'bg10',
        2: 'bg10',
        3: 'bg9',
        4: 'bg3',
        5: 'bg8',
        6: 'bg8',
        7: 'bg8',
        8: 'bg6',
        9: 'bg7',
        10: 'bg4',
        11: 'bg5',
        12: 'bg12',
        13: 'bg11',
    };

    $('#answers').on('click', ".form-check-input", function (e) {
        var api_query = this.id;
        var query = [];
        query = api_query.split('_');

        if (typeof checkbox_response[query[0]] == 'undefined') {
            checkbox_response[query[0]] = [query[1]];
        } else {
            if (this.checked == false) {
                checkbox_response[query[0]].pop(query[1]);
            } else {
                checkbox_response[query[0]].push(query[1]);
            }
        }
    });

    $('#answers').on('click', ".sweat-alert", function (e) {
        e.preventDefault();
        var message = this.value;

        var api_query = this.id;
        var query = [];
        query = api_query.split('_');

        if (query[1] == '9') {
            var parameters = {
                title: 'Message',
                width: 600,
                padding: '3em',
                html: this.value,
                showCloseButton: true,
                showCancelButton: true,
                focusConfirm: false,
                showCloseButton: true,
                cancelButtonText: 'Answer Again',
                cancelButtonColor: '#000',
                confirmButtonColor: '#026088',
                confirmButtonText: 'Skip',
                customClass: {
                    confirmButton: 'btn-rounded',
                    closeButton: 'close-button'
                }
            };
        } else {
            var parameters = {
                title: 'Message',
                width: 600,
                padding: '3em',
                html: this.value,
                showCloseButton: true,
                focusConfirm: false,
                confirmButtonColor: '#026088',
                confirmButtonText: 'Continue',
                customClass: {
                    confirmButton: 'btn-rounded',
                    closeButton: 'close-button'
                }
            };
        }
        if (message.length == 0) {
            var api_query = this.id;
            var query = [];
            query = api_query.split('_');
            var text = jQuery(this).text();
            if(text == 'Next'){
                getNextQuestion(query[0], query[1]);
            }else{
                response[query[0]] = query[1];
                getNextQuestion(query[0], query[1]);
            }



        } else {
            Swal.fire(parameters).then((result) => {

                if (!result.dismiss) {
                    var api_query = this.id;
                    var query = [];
                    query = api_query.split('_');
                    response[query[0]] = query[1];
                    getNextQuestion(query[0], query[1]);
                }

            });
        }

    });



    function getNextQuestion(question_id, option_id) {

        $.ajax({
            url: base_url + "/next_question/" + question_id + '/' + option_id,
            type: 'GET',
            dataType: "json",
            cache: false,

        }).done(function (data) {

            if (data.message) {
                var spinner = $('#loader').text('Submitting Responses ...');
                spinner.show();
                var token = $('input[name="_token"]').val();

                $.ajax({
                    url: base_url + "/submit",
                    type: 'POST',
                    dataType: "json",
                    data: {
                        'age': $('input[name="age"]').val(),
                        'gender': $('input[name="gender"]').val(),
                        'response': response,
                        'checkbox_response': checkbox_response,
                        '_token': token
                    },
                    cache: false,

                }).done(function (data) {
                    var user_id = data.user_id;
                    window.location.href = base_url + "/result/" + user_id;

                });

            } else {

                var question = data[0].question;
                var options = data[0].options;

                $('#question').empty();
                $('#background').removeClass();
                $('#background').addClass(backgrounds[question.id]);
                $('#question').text(question.question);
                $('#answers').empty();
                if (question.type == '3') {

                    if ($('#answers').hasClass('pad')) {
                        $('#answers').toggleClass('pad');
                    }

                    jQuery.each(options, function (i, val) {
                        var div = $('<div></div>').addClass('form-check form-check-flat form-check-dark form-check-inline');
                        var label = $('<label></label>').addClass('form-check-label').text(val.option);
                        var checkbox = $('<input/>').attr('type', 'checkbox').attr('required', 'required').addClass('form-check-input').attr('id', question.id + '_' + val.id);
                        var span = $('<i></i>').addClass('input-helper');

                        $(label).append(checkbox, span);
                        $(div).append(label);
                        $('#answers').append(div);
                    });
                    var div = $('<div></div>').addClass('form-group');
                    var button = $('<button></button>').addClass('bb sweat-alert').attr('id', question.id + '_' + options[0].id).text('Next');

                    $(div).append(button);
                    $('#answers').append(div);

                } else {

                    if (!$('#answers').hasClass('pad')) {
                        $('#answers').toggleClass('pad');
                    }

                    jQuery.each(options, function (i, val) {


                        var div = $('<div></div>').addClass('col-md-6 col-lg-6 inside');
                        if (typeof val.message !== 'undefined') {
                            var button = $('<button></button>').addClass('bb sweat-alert').attr('id', question.id + '_' + val.id).text(val.option).attr('value', val.message);
                        } else {
                            var button = $('<button></button>').addClass('bb sweat-alert').attr('id', question.id + '_' + val.id).text(val.option);
                        }


                        $(div).append(button);
                        $('#answers').append(div);
                    });


                }
            }


        });
    }





});
