<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>
    <link rel="apple-touch-icon" href="apple-touch-icon.png"/>
    <script type="text/javascript" src="http://www.google.com/jsapi"></script>
    <link rel="stylesheet" href="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css"/>
    <script src="http://code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
    <script type="text/javascript" src="conversions.js"></script>

    <title><?php = htmlspecialchars($_SERVER["HTTP_HOST"]) ?></title>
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
    <script>
        var jQT = new $.jQT({    // `new` keyword is now mandatory (was optional before rc6).
            icon: 'jqtouch.png',
            statusBar: 'black-translucent',
            preloadImages: []
        });
    </script>
</head>
<body onload="myinit()">
<div id="home">
    <div class="toolbar">
        <h1>Treadmill Science</h1>
    </div>
    <div>
        <script type="text/javascript"><!--
            window.googleAfmcRequest = {
                client: 'ca-mb-pub-3833861330075529',
                ad_type: 'text_image',
                output: 'html',
                channel: '8645826497',
                format: '320x50_mb',
                oe: 'utf8',
                color_border: '000000',
                color_bg: '000000',
                color_link: 'FFFFFF',
                color_text: 'CCCCCC',
                color_url: '999999',
            };
            //--></script>
        <script type="text/javascript"
                src="http://pagead2.googlesyndication.com/pagead/show_afmc_ads.js"></script>
    </div>
</div>
<div id="pacetomph" data-role="collapsible">
    <h1>Mile Pace to Speed (in MPH)</h1>
    <ul>
        <li class="fields">
            <?php
            echo 'Select Mile Pace [MM:SS]<br><select class="numbers" onchange="changepace()" name="minutes">';
            fill_option_int(3, 20, 10, "%d", "%d");
            echo '</select> : <select class="numbers" onchange="changepace()" name="seconds">';
            fill_option_int(0, 60, 0, "%d", "%02d");
            echo '</select>'
            ?>
        </li>
        <li class="fields" id="speed">
            Speed:<br>6.00 MPH
        </li>
    </ul>
</div>
<div id="mphtopace" data-role="collapsible">
    <h1>Speed (MPH) to Pace</h1>
    <ul>
        <li class="fields">
            <?php
            echo 'Select Speed (in MPH)<br><select class="numbers" onchange="changemph()" name="mph">';
            fill_option_decimal(10, 150, 60, 10);
            echo '</select>';
            ?>
        </li>
        <li class="fields" id="pace">
            Pace:<br>10'00"
        </li>
    </ul>
</div>
<div id="intervaltimetomph" data-role="collapsible">
    <h1>Interval Time to MPH</h1>
    <ul>
        <li class="fields">
            <?php
            $distances = array(50, 100, 200, 300, 400, 500, 600, 800, 1000, 1200, 1500, 1600);
            echo 'Select Interval Distance<br><select class="numbers" onchange="changeinterval()" name="intervaldistance">';
            fill_option_array($distances, 800);
            echo '</select>';
            ?>
        </li>
        <li class="fields">
            <?php
            echo 'Select Interval Time<br><select class="numbers" onchange="changeinterval()" name="intervalminutes">';
            fill_option_int(0, 10, 5, "%d", "%d");
            echo '</select> : <select class="numbers" onchange="changeinterval()" name="intervalseconds">';
            fill_option_int(0, 60, 0, "%d", "%02d");
            echo '</select>'
            ?>
        </li>
        <li class="fields" id="intervalmph">
            Speed:<br>6.00 MPH
        </li>
    </ul>
</div>
<div id="racetimetomph" data-role="collapsible">
    <h1>Race Time to MPH</h1>
    <ul>
        <li class="fields">
            <?php
            $distances = array("5k", "8k", "5 Mile", "10k", "15k", "10 Mile",
                "Half-Marathon", "30k", "Marathon", "50k", "50 Mile", "100 Mile");
            echo 'Select Race Distance<br><select class="numbers" onchange="changerace()" name="racedistance">';
            fill_option_array($distances, "10k");
            echo '</select>';
            ?>
        </li>
        <li>
            Under Construction
        </li>
    </ul>
</div>
<div id="walkbreakimpact" data-role="collapsible">
</div>
<div id="buildintervalplan" data-role="collapsible">
</div>
<div>
    <script type="text/javascript"><!--
        window.googleAfmcRequest = {
            client: 'ca-mb-pub-3833861330075529',
            ad_type: 'text_image',
            output: 'html',
            channel: '8645826497',
            format: '320x50_mb',
            oe: 'utf8',
            color_border: '000000',
            color_bg: '000000',
            color_link: 'FFFFFF',
            color_text: 'CCCCCC',
            color_url: '999999',
        };
        //--></script>
    <script type="text/javascript"
            src="http://pagead2.googlesyndication.com/pagead/show_afmc_ads.js"></script>
</div>

</body>
</html>
