$(document).ready(function() {
    //ToggleMenu button
    $('#responsive-menu').click(function(){
        $(this).toggleClass('active');
        $('#canvas-container').toggleClass('movePage');
        $('#nav-header-container').toggleClass('oncanvas');
    });



    $(".field").each(function () {
        const $wrapper = $(this);
        const $input = $wrapper.find("input, textarea, select");



        console.log($wrapper);

        function wrapperHasValue() {
            return $input.val() && $input.val().trim() !== "";
        }

        // 1. Beim Klicken: Label SOFORT hoch
        $input.on("focus click", function () {
            $wrapper.addClass("active");
        });

        // 2. Beim Tippen: NICHTS machen (keine Action)

        // 3. Beim Rausgehen: prüfen ob Wert drin ist
        $input.on("blur", function () {
            if (wrapperHasValue()) {
                $wrapper.addClass("active");
            } else {
                $wrapper.removeClass("active");
            }
        });

        // Falls vorgefüllte Werte existieren (Edit-Form)
        if (wrapperHasValue()) {
            $wrapper.addClass("active");
        }
    });

    /*

    // Ziel: alle .field wrapper (SilverStripe Standard) behandeln
    var $wrappers = $(".field");

    // Hilfsfunktion: prüft ob ein Input/Select/Textarea innerhalb Werte hat
    function wrapperHasValue($wrapper) {
        var $input = $wrapper.find("input, textarea, select").first();
        if (!$input.length) return false;
        if ($input.is("select")) {
            return $input.val() !== null && $input.val() !== "";
        }
        return $.trim($input.val() || "") !== "";
    }

    // Initial: beim Laden prüfen (z. B. edit forms)
    $wrappers.each(function() {
        var $w = $(this);
        if (wrapperHasValue($w)) {
            $w.addClass("active");
        } else {
            $w.removeClass("active");
        }
    });

    // Events: delegieren auf Inputs innerhalb .field
    $(document).on("input change focus blur", ".field input, .field textarea, .field select", function(e) {
        var $input = $(this);
        var $wrapper = $input.closest(".field");

        // Rausklicken → prüfen ob leer

        /*
        $input.on("blur input change", function () {
            if (wrapperHasValue($wrapper)) {
                $wrapper.addClass("active");
            } else {
                $wrapper.removeClass("active");
            }
        });*/
    /*

        $input.on("blur", function () {
            if (wrapperHasValue()) {
                $wrapper.addClass("active");
            } else {
                $wrapper.removeClass("active");
            }
        });

        $input.on("focus click", function () {
            $wrapper.addClass("active");
        });

        if (wrapperHasValue()) {
            $wrapper.addClass("active");
        }
    });*/
});
