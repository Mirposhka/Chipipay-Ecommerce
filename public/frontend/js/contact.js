$(function() {
    "use strict";

    var $form = $('#contactForm');
    if (!$form.length || !$.fn.validate) {
        return;
    }

    $form.validate({
        rules: {
            name: { required: true, minlength: 2 },
            subject: { required: true, minlength: 2 },
            phone: { required: true, minlength: 6 },
            email: { required: true, email: true },
            message: { required: true, minlength: 10 }
        },
        messages: {
            name: {
                required: "Please enter your name.",
                minlength: "Name must be at least 2 characters."
            },
            subject: {
                required: "Please enter a subject.",
                minlength: "Subject must be at least 2 characters."
            },
            phone: {
                required: "Please enter your phone number.",
                minlength: "Phone number must be at least 6 characters."
            },
            email: {
                required: "Please enter your email address.",
                email: "Please enter a valid email address."
            },
            message: {
                required: "Please enter a message.",
                minlength: "Message must be at least 10 characters."
            }
        },
        submitHandler: function(form) {
            var $btn = $('#contactSubmitBtn');
            var $feedback = $('#contactFeedback');
            $btn.prop('disabled', true).text('Sending...');
            $feedback.empty();

            $.ajax({
                type: "POST",
                url: $(form).attr('action'),
                data: $(form).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function(res) {
                    $feedback.html('<div class="alert alert-success mb-0">' + (res.message || 'Your message has been sent.') + '</div>');
                    form.reset();
                },
                error: function(xhr) {
                    var msg = 'Unable to send your message. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        if (firstKey && xhr.responseJSON.errors[firstKey].length) {
                            msg = xhr.responseJSON.errors[firstKey][0];
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $feedback.html('<div class="alert alert-danger mb-0">' + $('<div>').text(msg).html() + '</div>');
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Send Message');
                }
            });
        }
    });
});