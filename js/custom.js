
$(document).ready(function () {
    toggleNav();

    $("#collapse-btn").click(function () {

        $("#nav-block").slideToggle();

    });

    $(window).on("resize", function () {

        toggleNav();
    });

    function toggleNav() {
        if ($(window).width() < 576) {
            $("#collapse-btn").removeClass("d-none");
            $("#nav-block a").addClass("d-block");
            $("#nav-block a:last").removeClass("d-block");
            $("#nav-block").hide();
            console.log($(window).width());
        }
        else {
            $("#collapse-btn").addClass("d-none");
            $("#nav-block a").removeClass("d-block");
            $("#nav-block").show();
        }
    }

    $("#btn-ok").on("click", function () {
        var fName = $("#first-name").val();
        var lName = $("#last-name").val();
        var gender = $("#gender").val();
        var email = $("#email").val();
        var message = $("#message").val();

        if (fName == "" || lName == "" || gender == "0" || email == "") {
            alert("Please Fill Required Fields");
            return;
        }



        console.log({
            "First Name: ": fName,
            "Last Name: ": lName,
            "Gender Value: ": gender,
            "Gender Text: ": $("#gender option:selected").text(),
            "Email: ": email,
            "Mesage: ": message
        });

    });

    $("#first-name").on("blur", function () {
        if ($("#first-name").val() == "") {
            $("#first-name").css("border-color", "red");
        }
        else {
            $("#first-name").removeAttr("style");
        }
    });

    $("table").on("click", 'button.delete', function() {

        console.log("Table Clicked Specially At Button Prev TD: " + $(this).parent().prev().html());
        // $(this).parent().prev().remove();
        $(this).parentsUntil('tbody').remove();
    });

    console.log({
        "Window Width ": $(window).width(),
        "Table Width ": $("table").height(),
        "Navbar Width ": $('.navbar').width(),
        "Navbar InnerWidth ": $('.navbar').innerWidth(),
        "Navbar OuterWidth ": $('.navbar').outerWidth()
    })
});