<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/css/bootstrap.min.css"
          integrity="sha384-Zug+QiDoJOrZ5t4lssLdxGhVrurbmBWopoEl+M6BdEfwnCJZtKxi1KgxUyJq13dy" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
            integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
            crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
            integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
            crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/js/bootstrap.min.js"
            integrity="sha384-a5N7Y/aK3qNeh15eJKGWxsqtnX/wWdSZSKp+81YjTmS15nvnvxKHuzaWwXHDli+4"
            crossorigin="anonymous"></script>

    <script type="text/javascript" src="conversions.js"></script>

    <title>Treadmill Science</title>
    <style type="text/css">
    </style>
    <meta name="viewport" content="width = device-width">
    <?php
    // fill_option_int over range of [$low,$high)
    function fill_option_int($low, $high, $default, $value_format, $display_format)
    {
        for ($i = $low; $i < $high; $i++) {
            if ($i == $default) {
                printf("<option value\"" . $value_format . "\" selected=\"true\">"
                    . $display_format . "</option>\n", $i, $i);
            } else {
                printf("<option value\"" . $value_format . "\">" . $display_format . "</option>\n", $i, $i);
            }
        }
    }

    // fill_option_decimal over range of [$low,$high) / $factor
    function fill_option_decimal($low, $high, $default, $factor)
    {
        for ($i = $low; $i < $high; $i++) {
            if ($i == $default) {
                echo "<option value=\"$i\" selected=\"true\">" . (int)($i / $factor) . "." . ($i % $factor) . "</option>";
            } else {
                echo "<option value=\"$i\">" . (int)($i / $factor) . "." . ($i % $factor) . "</option>";
            }
        }
    }

    // fill_option_array
    function fill_option_array($choices, $default)
    {
        foreach ($choices as $choice) {
            if ($choice == $default) {
                echo "<option value=\"$choice\" selected=\"true\">" . $choice . "</option>";
            } else {
                echo "<option value=\"$choice\">" . $choice . "</option>";
            }
        }
    }

    ?>
</head>
<body onload="myinit()">
<div id="home">
    <div class="toolbar">
        <h1>Treadmill Science</h1>
    </div>
</div>
<div id="accordion" role="tablist">
    <div class="card-header" role="tab" id="pacetomph">
        <h5 class="mb-0">
            <a data-toggle="collapse" href="#collapsePaceToMph" role="button"
               aria-controls="collapsePaceToMph">
                Mile Pace to Speed (in MPH)</h1>
            </a>
        </h5>
        <div id="collapsePaceToMph" class="collapse" role="tabpanel" aria-labelledby="pacetomph"
             data-parent="#accordion">
            <div class="card-body">
                <div class="input-group" id="mile-pace-input-group">
                    <span class="input-group-prepend">
                    <label class="input-group-text" for="inputPaceMinutes">Select Mile Pace [MM:SS]</label>
                    </span>
                    <select id="inputPaceMinutes" class="numbers custom-select" onchange="changepace()" name="minutes">
                        <?php
                        fill_option_int(3, 20, 10, "%d", "%d");
                        ?>
                    </select>
                    <span class="input-group-append">
                        <label class="input-group-text" for="inputPaceSeconds">:</label></span>
                    <select class="numbers custom-select" id="#inputPaceSeconds" onchange="changepace()" name="seconds">';
                        <?php
                        fill_option_int(0, 60, 0, "%d", "%02d");
                        ?>
                    </select>
                </div>
                <div class="input-group" id="speed">
                    <span class="input-group-prepend">
                        <label class="input-group-text" for="outputMPH">Speed:</label>
                    </span>
                    <input type="text" class="form-control" readonly value="6.00">
                    <span class="input-group-append">
                        <label class="input-group-text" for="outputMPH">MPH<label>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="card-header" role="tab" id="mphtopace">
        <h5 class="mb-0">
            <a data-toggle="collapse" href="#collapseMphToPace" role="button"
               aria-controls="collapseMphToPace">
                Speed (MPH) to Pace
            </a>
        </h5>
        <div id="collapseMphToPace" class="collapse" role="tabpanel" aria-labelledby="mphtopace"
             data-parent="#accordion">
            <div class="card-body">
                <div class="fields">
                    <?php
                    echo 'Select Speed (in MPH)<br><select class="numbers" onchange="changemph()" name="mph">';
                    fill_option_decimal(10, 150, 60, 10);
                    echo '</select>';
                    ?>
                </div>
                <div class="fields" id="pace">
                    Pace:<br>10'00"
                </div>
            </div>
        </div>
    </div>
    <div class="card-header" role="tab" id="intervaltimetomph">
        <h5 class="mb-0">
            <a data-toggle="collapse" href="#collapseIntervalTimeToMph" role="button"
               aria-controls="collapseIntervalTimeToMph">
                Interval Time to MPH
            </a>
        </h5>
        <div id="collapseIntervalTimeToMph" class="collapse" role="tabpanel" aria-labelledby="intervaltimetomph"
             data-parent="#accordion">
            <div class="card-body">
                <div class="fields">
                    <?php
                    $distances = array(50, 100, 200, 300, 400, 500, 600, 800, 1000, 1200, 1500, 1600);
                    echo 'Select Interval Distance<br><select class="numbers" onchange="changeinterval()" name="intervaldistance">';
                    fill_option_array($distances, 800);
                    echo '</select>';
                    ?>
                </div>
                <div class="fields">
                    <?php
                    echo 'Select Interval Time<br><select class="numbers" onchange="changeinterval()" name="intervalminutes">';
                    fill_option_int(0, 10, 5, "%d", "%d");
                    echo '</select> : <select class="numbers" onchange="changeinterval()" name="intervalseconds">';
                    fill_option_int(0, 60, 0, "%d", "%02d");
                    echo '</select>'
                    ?>
                </div>
                <div class="fields" id="intervalmph">
                    Speed:<br>6.00 MPH
                </div>
            </div>
        </div>
    </div>
    <div class="card-header" role="tab" id="racetimetomph">
        <h5 class="mb-0">
            <a data-toggle="collapse" href="#collapseRaceTimeToMph" role="button"
               aria-controls="collapseRaceTimeToMph">
                Race Time to MPH
            </a>
        </h5>
        <div id="collapseRaceTimeToMph" class="collapse" role="tabpanel" aria-labelledby="racetimetomph"
             data-parent="#accordion">
            <div class="card-body">
                <div class="fields">
                    <?php
                    $distances = array("5k", "8k", "5 Mile", "10k", "15k", "10 Mile",
                        "Half-Marathon", "30k", "Marathon", "50k", "50 Mile", "100 Mile");
                    echo 'Select Race Distance<br><select class="numbers" onchange="changerace()" name="racedistance">';
                    fill_option_array($distances, "10k");
                    echo '</select>';
                    ?>
                </div>
                <div>
                    Under Construction
                </div>
            </div>
        </div>
    </div>
    <div id="walkbreakimpact" data-role="collapsible">
    </div>
    <div id="buildintervalplan" data-role="collapsible">
    </div>
</div>

</body>
</html>
