$(document).ready(function () {
    'use strict';

    $("#question_type").change(function (e) {

        e.preventDefault();
        var type = $("select[name='question_type_id']").val();
        $('#choices').remove();
        $('.option').remove();
        $('.score').remove();
        $('.option-message').remove();
        if (type == '2' | (type == '3')) {
            var div = $('<div></div>').addClass('form-group col-md-12').attr('id', 'choices');
            var input_label = $('<label></label>').text('Number of Choices');
            var input_field = $('<input>').addClass('form-control').attr('name', 'choices').attr('type', 'number').attr('id', 'choice_value').attr('max', '5').attr('required','required');
            $(div).append(input_label, input_field);
            $('.form-row').append(div);
        } else {
            $.each(['Yes', 'No'], function (index, value) {
                var div = $('<div></div>').addClass('form-group col-md-6 option');
                var input_label = $('<label></label>').text('Choice ' + (index + 1));
                var input_field = $('<input>').addClass('form-control').attr('name', 'options[]').attr('type', 'text').val(value).attr('required','required');
                $(div).append(input_label, input_field);

                var div1 = $('<div></div>').addClass('form-group col-md-6 score');
                var input_label_2 = $('<label></label>').text('Score for Option' + (index + 1));
                var input_2 = $('<input>').addClass('form-control').attr('name', 'scores[]').attr('step', '0.1').attr('min','0').attr('max','1');
                $(div1).append(input_label_2, input_2);

                $('.form-row').append(div, div1);
            });
        }
    });

    $('.form-row').on('keyup', "#choice_value", function (e) {

        $('.option').remove();
        $('.score').remove();

        if ($('#choice_value').val() > $('#choice_value').attr('max')) {
            alert('Choices should not Exceed ' + $('#choice_value').attr('max'));
        } else {
            for (var i = 0; i < $('#choice_value').val(); i++) {
                var div = $('<div></div>').addClass('form-group col-md-6 option');
                var input_label = $('<label></label>').text('Choice ' + (i + 1));
                var input_field = $('<input>').addClass('form-control').attr('name', 'options[]').attr('type', 'text').attr('required','required');
                $(div).append(input_label, input_field);

                var div1 = $('<div></div>').addClass('form-group col-md-6 score');
                var input_label_2 = $('<label></label>').text('Score for Option' + (i + 1));
                var input_2 = $('<input>').addClass('form-control').attr('name', 'scores[]').attr('step', '0.1').attr('min','0').attr('max','1');
                $(div1).append(input_label_2, input_2);

                $('.form-row').append(div, div1);
            }
        }
    });


});
