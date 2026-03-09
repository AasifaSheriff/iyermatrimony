/**
 * Global Form Validation Configuration
 * Iyer Matrimony
 */

$(document).ready(function() {
    // Default validation settings
    $.validator.setDefaults({
        errorElement: 'span',
        errorClass: 'invalid-feedback',
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).addClass('is-valid').removeClass('is-invalid');
        },
        errorPlacement: function(error, element) {
            if (element.parent('.input-group').length) {
                error.insertAfter(element.parent());
            } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                error.appendTo(element.closest('.form-group') || element.parent());
            } else {
                error.insertAfter(element);
            }
        }
    });

    // Custom method for phone number
    $.validator.addMethod("phoneIN", function(phone_number, element) {
        phone_number = phone_number.replace(/\s+/g, "");
        return this.optional(element) || phone_number.length > 9 &&
            phone_number.match(/^[6-9]\d{9}$/);
    }, "Please specify a valid mobile number");

    // Initialize validations based on IDs
    if ($("#loginForm").length) {
        $("#loginForm").validate();
    }

    if ($("#registerForm").length) {
        $("#registerForm").validate({
            rules: {
                full_name: {
                    required: true
                },
                password: {
                    minlength: 6,
                    required: true
                },
                confirm_password: {
                    equalTo: "[name='password']",
                    required: true
                },
                phone: {
                    phoneIN: true,
                    required: true
                },
                terms: {
                    required: true
                }
            },
            messages: {
                full_name: {
                    required: "Please enter the name"
                },
                password: {
                    required: "Please enter a password",
                    minlength: "Password must be at least 6 characters"
                },
                confirm_password: {
                    required: "Please confirm your password",
                    equalTo: "Passwords do not match"
                },
                phone: {
                    required: "Please enter your mobile number"
                },
                terms: {
                    required: "You must agree to the terms"
                }
            }
        });
    }

    if ($("#contactForm").length) {
        $("#contactForm").validate({
            messages: {
                name: {
                    required: "Please enter the name"
                }
            }
        });
    }

    if ($("#forgotPwdForm").length) {
        $("#forgotPwdForm").validate();
    }

    if ($("#changePwdForm").length) {
        $("#changePwdForm").validate({
            rules: {
                new_password: {
                    minlength: 6
                },
                confirm_password: {
                    equalTo: "[name='new_password']"
                }
            }
        });
    }

    if ($("#resetPwdForm").length) {
        $("#resetPwdForm").validate({
            rules: {
                password: {
                    minlength: 6
                },
                confirm_password: {
                    equalTo: "[name='password']"
                }
            }
        });
    }

    if ($("#editProfileForm").length) {
        $("#editProfileForm").validate({
            rules: {
                full_name: {
                    required: true
                }
            },
            messages: {
                full_name: {
                    required: "Please enter the name"
                }
            }
        });
    }

    if ($("#verifyOtpForm").length) {
        $("#verifyOtpForm").validate();
    }
});
