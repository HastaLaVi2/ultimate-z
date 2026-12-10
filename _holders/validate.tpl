{**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 *}

<!-- form validation -->
<script src="{$zContent->srcFull["scripts"]}/jquery/jquery.validate.min.js"></script>
<script type="text/javascript">
var formMessages = {
    req: "{zThis z='Please fill out the field.'}",
    username_req: "{zThis z='Please enter a username.'}",
    name_req: "{zThis z='Please enter a name.'}",
    username_remote: "{zThis z='A user with the exact name provided already exists.'}",
    surname_req: "{zThis z='Please enter a surname.'}",
    email_req: "{zThis z='Please enter an email.'}",
    password_req: "{zThis z='Please enter a password.'}",
    confirm_password_req: "{zThis z='Please enter password again.'}",
    confirm_password_equal: "{zThis z='Passwords do not match.'}",
    rank_req: "{zThis z='Please choose a rank.'}",
    site_name_req: "{zThis z='Please enter a site name.'}"
};
function formCheck(form, zRules, zMessages, ajax) {
    $("#"+form).validate({
        // assign the function to the submit button
        submitHandler: function(form, event) {
            if (ajax && ajax == true) {
                event.preventDefault();
                return false;
            } else  {
                form.submit();
            }
        },
        // rules for each element of the form
        rules: zRules,
        // warning messages unless the rules are not handled
        messages: zMessages,
        // if there is an error display the error message in the 'help-box'-classed div
        errorPlacement: function(error, element) {
            $(element).parent().next(".help-box").html(error.html());
        },
        highlight: function(element) {
            $(element).parent().next(".help-box").addClass("alertBack whiteText animation");
            $(element).parent().next(".help-box").css("padding", "16px");
        },
        // when the error is fulfilled, remove the error message from the 'help-box'-classed div
        unhighlight: function(element) {
             $(element).parent().next(".help-box").css("padding", "0");
             $(element).parent().next(".help-box").removeClass("alertBack whiteText animation");
             $(element).parent().next(".help-box").html("");
        }
    });
}
</script>
