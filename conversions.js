// TODO continue to refactor from C-like JS to more idiomatic
$(function () {
    function changepace() {
        var minutes = document.getElementsByName('minutes')[0].value;
        var seconds = document.getElementsByName('seconds')[0].value;
        var mph = 3600 / (parseFloat(minutes) * 60 + parseFloat(seconds));


        $('#outputMPH').val(mph.toFixed(2));
    }

    function changeinterval() {
        var minutes = document.getElementsByName('intervalminutes')[0].value;
        var seconds = document.getElementsByName('intervalseconds')[0].value;
        var meters = document.getElementsByName('intervaldistance')[0].value;
        var mph = 3600 / (parseFloat(minutes) * 60 + parseFloat(seconds)) * parseFloat(meters) / 1609.344;


        $('#outputIntervalMPH').val(mph.toFixed(2));
    }

    function mphToPace(mph) {
        var seconds = 3600 / parseFloat(mph);
        var minutes = seconds / 60;
        seconds = seconds % 60;
        minutes = Math.trunc(minutes);
        seconds = seconds.toFixed(1);
        if (seconds >= 10) {
            return(minutes + ':' + seconds);
        }
        else {
            return(minutes + ':0' + seconds);
        }
    }
    function changemph() {
        var mph = document.getElementsByName('inputMPH')[0].value;


        $('#outputPace').val(mphToPace(mph))
    }

    function changeinclineequiv() {
        var mph = document.getElementsByName('inclinemph')[0].value;
        var incline = document.getElementsByName('inclinepercent')[0].value;

        var equiv = mph * (1 +
                    (
                        (incline / 100.0)
                        - (mph / 1000.0)
                    ) * 4.5
                )
        $('#outputInclineEquiv').val(mphToPace(equiv));

    }


    $(document).on('change', '[data-calc="pacetomph"]', function () {
        changepace();
    });

    $(document).on('change', '[data-calc="intervalpace"]', function () {
        changeinterval();
    });

    $(document).on('change', '[data-calc="mphtopace"]', function () {
        changemph();
    });

    $(document).on('change', '[data-calc="inclineequiv"]', function () {
        changeinclineequiv();
    });
    changepace();
    changemph();
    changeinterval();
    changeinclineequiv();
});

function setTmill() {
    element = document.getElementbyID("treadmill");
    element.innerHTML = "hey";
}



