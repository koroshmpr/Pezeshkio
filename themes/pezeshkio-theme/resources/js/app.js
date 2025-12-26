import $ from "jquery";
import Swiper from 'swiper/bundle';
import AOS from 'aos';
import Alpine from 'alpinejs'

document.addEventListener('DOMContentLoaded', function () {
    window.Alpine = Alpine;
    Alpine.start();
    AOS.init();
    document.querySelectorAll('.post-slider').forEach((slider , i) => {
        let autoplaySpeed = slider.dataset.autoplay ? parseInt(slider.dataset.autoplay) : 3000;
        let perPage = slider.dataset.perpage ? parseInt(slider.dataset.perpage) : 3;
        let perPageMobile = slider.dataset.mobile ? parseFloat(slider.dataset.mobile) : 1;
        let perfix = slider.dataset.perfix ?? 'slider';
        let direction = slider.dataset.direction ?? 'horizontal';
        let index = slider.dataset.index ?? i;

        new Swiper(slider, {
            direction: direction,
            grabCursor: true,
            speed: 1000,
            effect: 'slide',
            spaceBetween: 20,
            slidesPerView: perPageMobile,
            breakpoints: {
                992: {
                    slidesPerView: perPage,
                    centeredSlides: false,
                }
            },
            pagination: {
                el: '.swiper-pagination',
            },
            navigation: {
                nextEl: `.${perfix}-next-${index}`,
                prevEl: `.${perfix}-prev-${index}`,
            },
            autoplay: {
                delay: autoplaySpeed,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
        });
    });

// // Get references to the radio buttons and the "Field of Work" input field
//     const doctorRoleRadio = document.getElementById('doctor-role');
//     const patientRoleRadio = document.getElementById('patient-role');
//     const doctorField = document.getElementById('doctor-field');
//
// // Function to show or hide the "Field of Work" input field based on the selected role
//     function toggleDoctorField() {
//         if (doctorRoleRadio.checked) {
//             doctorField.style.display = 'block';
//         } else {
//             doctorField.style.display = 'none';
//         }
//     }
//
// // Add event listeners to the radio buttons to toggle the "Field of Work" input field
//     doctorRoleRadio.addEventListener('change', toggleDoctorField);
//     patientRoleRadio.addEventListener('change', toggleDoctorField);
//
// // Initialize the form state
//     toggleDoctorField();

})

// custom-login.js
// function executeRecaptcha() {
//     grecaptcha.ready(function () {
//         grecaptcha.execute('6LcASF0pAAAAAEA_ADv8J6dVKsoA118TqiCjlA0Q', { action: 'register_form' })
//             .then(function (token) {
//                 $('#g-recaptcha-response').val(token);
//             });
//     });
// }

$(document).ready(function ($) {
    $('#custom-registration-form').on('submit', async function (e) {
        e.preventDefault();
        // await executeRecaptcha();
        setTimeout(function () {
            var userRole = $('input[name="user_role"]:checked').val();
            var firstName = $('#user_first_name_register').val();
            var lastName = $('#user_last_name_register').val();
            var userEmail = $('#user_email_register').val();
            var userPassword = $('#user_password_register').val();
            // var recaptchaResponse = $('#g-recaptcha-response').val(); // Get reCAPTCHA response

            $.ajax({
                type: 'POST',
                url: custom_login_vars.ajax_url,
                data: {
                    action: 'handle_custom_registration_form',
                    register: true,
                    user_role: userRole,
                    user_first_name: firstName,
                    user_last_name: lastName,
                    user_email: userEmail,
                    user_password: userPassword,
                    // 'g-recaptcha-response': recaptchaResponse,
                },
                dataType: 'json', // Expect JSON response
                success: function (response) {
                    if (response.register_status === 'success') {
                        alert(response.message);

                        // Redirect to the specified URL after a delay
                        setTimeout(function () {
                            window.location.href = response.redirect_url;
                        }, 1000);
                    }else {
                        // Display an error message or handle the error as needed
                        alert(response.message);
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error('AJAX request failed:', textStatus, errorThrown);
                }
            });
        }, 1000)
    });
    $('#custom-login-form').on('submit', function (e) {
        e.preventDefault();

        // Get user role, email, and password from the form
        var userRole = $('input[name="user_role"]:checked').val();
        var userEmail = $('#user_email').val();
        var userPassword = $('#user_password').val();

        // Send an AJAX request to check the approval status
        $.ajax({
            type: 'POST',
            url: custom_login_vars.ajax_url,
            data: {
                action: 'check_doctor_approval',
                user_role: userRole,
                user_email: userEmail,
                user_password: userPassword, // Include user password
            },
            dataType: 'json', // Expect JSON response
            success: function (response) {
                if (response.approval_status === 'approved') {
                    // Trigger login if the user is approved
                    $.ajax({
                        type: 'POST',
                        url: custom_login_vars.ajax_url,
                        data: {
                            action: 'handle_custom_login',
                            login: true, // Include this parameter to trigger handle_custom_login
                            user_email: userEmail,
                            user_password: userPassword,
                            user_role: userRole
                        },
                        dataType: 'json',
                        success: function (loginResponse) {
                            if (loginResponse.login_status === 'success') {
                                window.location.href = loginResponse.redirect_url;
                            } else {
                                alert(loginResponse.message || "Login failed.");
                            }
                        }
                    });
                } else if (response.approval_status === 'pending') {
                    alert('حساب تایید نشده است')
                    // Handle pending approval
                } else {
                    // Handle other cases (like errors)
                    alert(response.message || "An unexpected error occurred.");
                }
            }


        });
    });
    $('#change_credentials_form').on('submit', function(e) {
        e.preventDefault();

        var newEmail = $('#new_email').val();
        var newFirstName = $('#new_firstname').val();
        var newLastName = $('#new_lastname').val();
        var newPassword = $('#new_password').val();
        var confirmNewPassword = $('#confirm_new_password').val();

        // Check if any field other than the first name or last name is filled
        if (newEmail || newPassword || confirmNewPassword || newFirstName || newLastName) {
            $.ajax({
                url: custom_login_vars.ajax_url,
                type: 'POST',
                data: {
                    action: 'update_user_credentials',
                    new_email: newEmail,
                    new_firstname: newFirstName,
                    new_lastname: newLastName,
                    new_password: newPassword,
                    confirm_new_password: confirmNewPassword,
                    security: custom_login_vars.nonce
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        // Display success message or perform any other action
                        alert(data.message);
                    } else {
                        // Display error message
                        alert(data.message);
                    }
                },
                error: function(errorThrown) {
                    // Display error message
                    alert('Error: ' + errorThrown);
                }
            });
        } else {
            alert('هیچ فیلدی پر نشده است');
        }
    });
    $('#question-submission-form').on('submit', function(e) {
        e.preventDefault();

        var formData = $(this).serialize(); // Serialize form data

        $.ajax({
            url: custom_login_vars.ajax_url,
            type: 'POST',
            data: formData + '&action=handle_question_submission', // Include serialized form data and action
            success: function(response) {
                if (response.success) {
                    alert(response.data); // Display success message
                    setTimeout(function() {
                        location.reload(); // Reload the page after 5 seconds
                    }, 5000); // 5000 milliseconds = 5 seconds
                } else {
                    alert('Failed to submit the question.'); // Display error message
                }
            },
            error: function() {
                alert('Failed to submit the question.'); // Display error message
            }
        });
    });
});