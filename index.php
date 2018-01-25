<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>
    <meta name="description" content="A collection of pace conversions to/from MPH, built with my iPhone and treadmill in mind."/>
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

    <title>Treadmill Science - a collection of treadmill pace conversion calculators</title>
    <style type="text/css">
    </style>
    <meta name="viewport" content="width = device-width">
    <?php
    function fill_option_array_with_display_values($values, $display_values, $default)
    {
        foreach ($values as $key => $choice) {
            if ($choice == $default) {
                echo "<option value=\"$choice\" selected=\"true\">" . $display_values[$key] . "</option>";
            } else {
                echo "<option value=\"$choice\">" . $display_values[$key] . "</option>";
            }
        }
    }

    // fill_option_int over range of [$low,$high)
    function fill_option_int($low, $high, $default, $value_format, $display_format)
    {
        $values = [];
        $displays = [];
        for ($i = $low; $i < $high; $i++) {
            $values[] = sprintf($value_format, $i);
            $displays[] = sprintf($display_format, $i);
        }
        $choice = sprintf($value_format, $default);
        fill_option_array_with_display_values($values, $displays, $choice);
    }

    // fill_option_decimal over range of [$low,$high) by $step
    function fill_option_decimal($low, $high, $default, $step)
    {
        for ($i = $low; $i < $high; $i += $step) {
            if (abs($i - $default) < ($step / 2.0)) {
                printf("<option value=\"%.1f\" selected=\"true\">%.1f</option>", $i, $i);
            } else {
                printf("<option value=\"%.1f\">%.1f</option>", $i, $i);
            }
        }
    }


    // fill_option_array
    function fill_option_array($choices, $default)
    {
        fill_option_array_with_display_values($choices, $choices, $default);
    }

    ?>
</head>
<body>
<div id="home">
    <div class="toolbar">
        <h1>Treadmill Pace Conversions</h1>
    </div>
</div>
<div id="accordion" role="tablist">
    <a data-toggle="collapse" href="#collapsePaceToMph" role="button"
       aria-controls="collapsePaceToMph">
        <div class="card-header" role="tab" id="pacetomph">
            <h5 class="mb-0">
                Mile Pace to Speed (in MPH)</h1>
            </h5>
        </div>
    </a>
    <div id="collapsePaceToMph" class="collapse" role="tabpanel" aria-labelledby="pacetomph"
         data-parent="#accordion">
        <div class="card-body">
            <div class="input-group" id="mile-pace-input-group">
                    <span class="input-group-prepend">
                    <label class="input-group-text" for="inputPaceMinutes">Mile Pace</label>
                    </span>
                <select id="inputPaceMinutes" class="custom-select" name="minutes" data-calc="pacetomph">
                    <?php fill_option_int(3, 20, 10, "%d", "%d"); ?>
                </select>
                    <span class="input-group-append">
                        <label class="input-group-text" for="inputPaceSeconds">:</label></span>
                <select class="custom-select" id="inputPaceSeconds" name="seconds" data-calc="pacetomph">';
                    <?php fill_option_int(0, 60, 0, "%d", "%02d"); ?>
                </select>
            </div>
            <div class="input-group">
                    <span class="input-group-prepend">
                        <label class="input-group-text" for="outputMPH">Speed:</label>
                    </span>
                <input type="text" id="outputMPH" readonly class="form-control" value="6.00">
                    <span class="input-group-append">
                        <label class="input-group-text" for="outputMPH">MPH<label>
                    </span>
            </div>
        </div>
    </div>
    <a data-toggle="collapse" href="#collapseMphToPace" role="button"
       aria-controls="collapseMphToPace">
        <div class="card-header" role="tab" id="mphtopace">
            <h5 class="mb-0">
                Speed (MPH) to Pace
            </h5>
        </div>
    </a>
    <div id="collapseMphToPace" class="collapse" role="tabpanel" aria-labelledby="mphtopace"
         data-parent="#accordion">
        <div class="card-body">
            <div class="input-group" id="mph-input-group">
                    <span class="input-group-prepend">
                    <label class="input-group-text" for="inputMPH">Speed</label>
                    </span>
                <select class="custom-select" name="inputMPH" data-calc="mphtopace">
                    <?php fill_option_decimal(1.0, 15.0, 6.0, 0.1); ?>
                </select>
                <span class="input-group-append">
                <label class="input-group-text" for="inputMPH">MPH</label>
                </span>

            </div>
            <div class="input-group">
                    <span class="input-group-prepend">
                        <label class="input-group-text" for="outputPace">Pace:</label>
                    </span>
                <input type="text" id="outputPace" readonly class="form-control" value="10'00&quot;">
                <span class="input-group-append">
                <label class="input-group-text" for="inputMPH">per mile</label>
                </span>
            </div>
        </div>
    </div>
    <a data-toggle="collapse" href="#collapseIntervalTimeToMph" role="button"
       aria-controls="collapseIntervalTimeToMph">
        <div class="card-header" role="tab" id="intervaltimetomph">
            <h5 class="mb-0">
                Interval Time to MPH
            </h5>
        </div>
    </a>
    <div id="collapseIntervalTimeToMph" class="collapse" role="tabpanel" aria-labelledby="intervaltimetomph"
         data-parent="#accordion">
        <div class="card-body">
            <div class="fields">
                <?php
                $distances = array(50, 100, 200, 300, 400, 500, 600, 800, 1000, 1200, 1500, 1600);
                ?>
                Select Interval Distance / Pace:
                <div class="input-group">
                    <select class="custom-select" name="intervaldistance" data-calc="intervalpace">
                        <?php fill_option_array($distances, 800); ?>
                    </select>
                                    <span class="input-group-append">
                <label class="input-group-text" for="intervaldistance">m in</label>
                </span>
                    <select name="intervalminutes" class="custom-select" data-calc="intervalpace">
                        <?php fill_option_int(0, 10, 5, "%d", "%d"); ?>
                    </select>
                    <span class="input-group-append">
                        <label class="input-group-text" for="inputPaceSeconds">:</label></span>
                    <select class="custom-select" name="intervalseconds" data-calc="intervalpace">
                        <?php fill_option_int(0, 60, 0, "%d", "%02d"); ?>
                    </select>
                </div>
            </div>
            <div class="input-group">
                    <span class="input-group-prepend">
                        <label class="input-group-text" for="outputIntervalMPH">Speed:</label>
                    </span>
                <input type="text" id="outputIntervalMPH" readonly class="form-control" value="6.00">
                    <span class="input-group-append">
                        <label class="input-group-text" for="outputIntervalMPH">MPH<label>
                    </span>
            </div>
        </div>
    </div>
    <a data-toggle="collapse" href="#collapseInclineEquivalent" role="button"
       aria-controls="collapseInclineEquivalent">
        <div class="card-header" role="tab" id="inclineequivalent">
            <h5 class="mb-0">
                Incline Equivalent Pace
            </h5>
        </div>
    </a>
    <div id="collapseInclineEquivalent" class="collapse" role="tabpanel" aria-labelledby="inclineequivalent"
         data-parent="#accordion">
        <div class="card-body">
            <div class="input-group">
                <span class="input-group-prepend">
                    <label class="input-group-text" for="inclinemph">Speed:</label>
                </span>
                <select class="custom-select" name="inclinemph" data-calc="inclineequiv">
                    <?php fill_option_decimal(3.0, 15.0, 6.0, 0.1) ?>
                </select>
                <span class="input-group-append">
                    <label class="input-group-text" for="inclinepercent">Incline %:</label>
                </span>
                <select class="custom-select" name="inclinepercent" data-calc="inclineequiv">
                    <?php fill_option_decimal(0.0, 15.0, 1.0, 0.5) ?>
                </select>
            </div>
            <div class="input-group">
                    <span class="input-group-prepend">
                        <label class="input-group-text" for="outputInclineEquiv">Equivalent pace:</label>
                    </span>
                <input type="text" id="outputInclineEquiv" readonly class="form-control" value="??">
            </div>
            I fudged the calculation explained for <a href="http://mervsrunning.com/runcalc">Merv's Running
                Calculator</a> for the above.<br/>

            If you want numbers sourced directly from real-life data, go to <a
                href="https://www.hillrunner.com/calculators/treadmill-pace-conversions/">Hill Runner Treadmill Pace
                Conversions</a> I just wanted something that came up on my iPhone cleanly.
            <br/>Of course, <a
                href="https://www.realclearscience.com/quick_and_clear_science/2017/05/30/you_may_need_to_run_15_faster_on_a_treadmill_to_equal_running_outside.html">You
                May Need to Run 15% Faster on a Treadmill to Equal Running Outside</a> completely disagrees.
        </div>
    </div>
    <?php
    function card_header($title)
    {
    }

    ?>

    <a data-toggle="collapse" href="#collapseRaceTimeToMph" role="button"
       aria-controls="collapseRaceTimeToMph">
        <div class="card-header" role="tab" id="racetimetomph">
            <h5 class="mb-0">
                Race Time to MPH/Pace
            </h5>
        </div>
    </a>
    <div id="collapseRaceTimeToMph" class="collapse" role="tabpanel" aria-labelledby="racetimetomph"
         data-parent="#accordion">
        <div class="card-body">
            Race info:
            <div class="input-group">
                <span class="input-group-prepend">
                    <label class="input-group-text" for="racedistance">Race Distance:</label>
                </span>
                <select class="custom-select" name="racedistance">
                    <?php
                    $distances = array("5k", "8k", "5 Mile", "10k", "15k", "10 Mile",
                        "Half-Marathon", "30k", "Marathon", "50k", "50 Mile", "100 Mile");
                    fill_option_array($distances, "10k");
                    ?>
                </select>
            </div>
            <div class="input-group" id="mile-pace-input-group">
                <span class="input-group-prepend">
                    <label class="input-group-text" for="raceminutes">Race time</label>
                </span>
                <select id="inputPaceMinutes" class="custom-select" name="racehours" data-calc="racetime">
                    <?php fill_option_int(0, 48, 0, "%d", "%d"); ?>
                </select>
                <span class="input-group-append">
                    <label class="input-group-text" for="inputPaceSeconds">:</label>
                </span>
                <select id="inputPaceMinutes" class="custom-select" name="raceminutes" data-calc="racetime">
                    <?php fill_option_int(0, 60, 10, "%d", "%d"); ?>
                </select>
                <span class="input-group-append">
                    <label class="input-group-text" for="inputPaceSeconds">:</label>
                </span>
                <select class="custom-select" id="inputPaceSeconds" name="raceseconds" data-calc="racetime">';
                    <?php fill_option_int(0, 60, 0, "%d", "%02d"); ?>
                </select>
            </div>
            Results:
            <div class="input-group">
                <span class="input-group-prepend">
                    <label class="input-group-text" for="racepace">Race pace:</label>
                </span>
                <input type="text" id="racepace" readonly class="form-control" value="??">
            </div>
            <div class="input-group">
                <span class="input-group-prepend">
                    <label class="input-group-text" for="racepace">Race speed (MPH):</label>
                </span>
                <input type="text" id="racespeed" readonly class="form-control" value="??">
            </div>
        </div>
        <div id="walkbreakimpact" data-role="collapsible">
        </div>
        <div id="buildintervalplan" data-role="collapsible">
        </div>
    </div>
    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    <!-- TreadmillScience -->
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-3833861330075529"
         data-ad-slot="6768203509"
         data-ad-format="auto"></ins>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
</body>
</html>
