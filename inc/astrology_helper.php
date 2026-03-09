<?php
// Function to generate options for planet positions (1-12)
function getHouseOptions($selectedValue = 0) {
    $options = '';
    $houses = [
        1 => '1 - மேஷம்', 2 => '2 - ரிஷபம்', 3 => '3 - மிதுனம்', 4 => '4 - கடகம்',
        5 => '5 - சிம்மம்', 6 => '6 - கன்னி', 7 => '7 - துலாம்', 8 => '8 - விருச்சிகம்',
        9 => '9 - தனுசு', 10 => '10 - மகரம்', 11 => '11 - கும்பம்', 12 => '12 - மீனம்'
    ];
    $options .= '<option value="0"' . ($selectedValue == 0 ? ' selected' : '') . '>--Select--</option>';
    foreach ($houses as $val => $label) {
        $selected = ($selectedValue == $val) ? ' selected' : '';
        $options .= '<option value="' . $val . '"' . $selected . '>' . $label . '</option>';
    }
    return $options;
}

// Function to generate the CSS Grid for Rasi/Amsha mapping
function renderChakraGrid($chartTitle, $dataMap, $vakkiramMap = []) {
    // $dataMap should be array: planetName => houseNum (1-12)
    // houses 1-12 map to specific visual squares on a 4x4 grid edge.
    // Box positions mapping (Top-Left is 12, going clockwise: 1, 2, 3, 4(Right-Top), etc.)
    // House 1 = Mesham (Top Row, 2nd column)
    // Map House # -> Top/Left CSS coordinates.
    $houseCoords = [
        12 => "top: 0; left: 0;",      1 => "top: 0; left: 25%;",     2 => "top: 0; left: 50%;",     3 => "top: 0; left: 75%;",
        11 => "top: 25%; left: 0;",                                                                  4 => "top: 25%; left: 75%;",
        10 => "top: 50%; left: 0;",                                                                  5 => "top: 50%; left: 75%;",
        9  => "top: 75%; left: 0;",    8 => "top: 75%; left: 25%;",   7 => "top: 75%; left: 50%;",   6 => "top: 75%; left: 75%;"
    ];

    // Group planets by the house they reside in
    $contentsByHouse = array_fill(1, 12, []);
    $contentsByHouse[12] = []; // explicit

    // Planet short labels for chart
    $labels = [
        'lagnam' => '<span class="text-primary fw-bold">ல</span>',
        'sun' => 'சூ', 'moon' => 'சந்', 'mars' => 'செவ்', 'mercury' => 'புத',
        'jupiter' => 'வியா', 'venus' => 'சுக்', 'saturn' => 'சனி', 'rahu' => 'ராகு', 'ketu' => 'கேது', 'mandi' => 'மாந்தி'
    ];

    foreach($dataMap as $planet => $houseNum) {
        if((int)$houseNum >= 1 && (int)$houseNum <= 12) {
            $val = $labels[$planet] ?? $planet;
            // append Vakkiram indicator if applicable
            if(isset($vakkiramMap[$planet]) && $vakkiramMap[$planet] == 1) {
                $val .= '<span style="font-size:0.7em; color:red;">(வ)</span>';
            }
            $contentsByHouse[(int)$houseNum][] = $val;
        }
    }

    $html = '<h4 class="text-center fw-bold mb-3 mt-4" style="color: #821111; font-size : 20px">' . $chartTitle . '</h4>';
    $html .= '<div class="rasi-chakra-chart mx-auto" style="position:relative; width:300px; height:300px; border:2px solid #821111; background:#fff;">';
    
    // Draw edges
    for($i=1; $i<=12; $i++) {
        $coord = $houseCoords[$i];
        $planetStr = implode('<br>', $contentsByHouse[$i]);
        // Visual house number in corner just for reference, if desired, but user design showed number top left.
        $html .= '<div class="box" style="position:absolute; width:25%; height:25%; border:1px solid #ccc; text-align:center; padding:5px; font-size:0.85em; ' . $coord . '">';
        $html .= '<span style="position:absolute; top:2px; left:4px; font-size:0.6em; color:#999;">'.$i.'</span>';
        $html .= '<div style="margin-top:10px; line-height:1.2;">'.$planetStr.'</div>';
        $html .= '</div>';
    }

    // Center Box
    $chartType = strpos($chartTitle, 'ராசி') !== false ? 'ராசி' : 'அம்சம்';
    $html .= '<div class="center-box" style="position:absolute; top:25%; left:25%; width:50%; height:50%; border:1px solid #ccc; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:1.5em; color:#821111; opacity:0.3;">';
    $html .= $chartType;
    $html .= '</div>';
    
    $html .= '</div>';
    return $html;
}
?>
