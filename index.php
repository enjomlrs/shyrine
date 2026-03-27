<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sofia The First Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="scene-wrapper">

    <?php
    require_once __DIR__ . '/calculator.php';

    $calc = new Calculator();
    $current_val = isset($_POST['expression']) ? $_POST['expression'] : "";

    // This flag tracks if the current screen is a newly calculated result
    $is_result = isset($_POST['is_result']) ? $_POST['is_result'] : "0";

    if (isset($_POST['btn'])) {
        $pressed = $_POST['btn'];

        if ($pressed == 'AC') {
            $current_val = "";
            $is_result = "0"; 
        } elseif ($pressed == 'DEL') {
            $current_val = substr($current_val, 0, -1);
            $is_result = "0"; 
        } elseif ($pressed == '=') {
            $current_val = $calc->calculate($current_val);
            $is_result = "1"; 
        } else {
            if ($is_result === "1") {
                if (is_numeric($pressed) || $pressed === '.') {
                    $current_val = $pressed;
                } else {
                    if ($calc->isValidInput($current_val, $pressed)) {
                        $current_val .= $pressed;
                    }
                }
                $is_result = "0"; 
            } else {
                if ($calc->isValidInput($current_val, $pressed)) {
                    $current_val .= $pressed;
                }
            }
        }
    }
    ?>
    
    <img src="img/Clover.png" alt="Clover the Rabbit" class="character clover">
    
    <div class="calculator-card">
        <form method="POST">
            <div class="screen">
                <?php 
                    // This swaps * and / for × and ÷ just for the visual display
                    $display_val = str_replace(['*', '/'], ['×', '÷'], $current_val);
                    echo htmlspecialchars($display_val === "" ? "0" : $display_val); 
                ?>
            </div>
            
            <input type="hidden" name="expression" value="<?php echo htmlspecialchars($current_val); ?>">
            <input type="hidden" name="is_result" value="<?php echo htmlspecialchars($is_result); ?>">

            <div class="button-grid">
                <button type="submit" name="btn" value="AC" class="btn-pink">AC</button>
                <button type="submit" name="btn" value="DEL" class="btn-pink">DEL</button>
                <button type="submit" name="btn" value="/" class="btn-yellow">÷</button>
                <button type="submit" name="btn" value="*" class="btn-yellow">×</button>

                <button type="submit" name="btn" value="7" class="btn-num">7</button>
                <button type="submit" name="btn" value="8" class="btn-num">8</button>
                <button type="submit" name="btn" value="9" class="btn-num">9</button>
                <button type="submit" name="btn" value="-" class="btn-yellow">-</button>

                <button type="submit" name="btn" value="4" class="btn-num">4</button>
                <button type="submit" name="btn" value="5" class="btn-num">5</button>
                <button type="submit" name="btn" value="6" class="btn-num">6</button>
                <button type="submit" name="btn" value="+" class="btn-yellow">+</button>

                <button type="submit" name="btn" value="1" class="btn-num">1</button>
                <button type="submit" name="btn" value="2" class="btn-num">2</button>
                <button type="submit" name="btn" value="3" class="btn-num">3</button>
                <button type="submit" name="btn" value="=" class="btn-yellow btn-equal">=</button>

                <button type="submit" name="btn" value="0" class="btn-num btn-zero">0</button>
                <button type="submit" name="btn" value="." class="btn-num">.</button>
            </div>
        </form>
    </div>

    <img src="img/sofia.png" alt="Sofia" class="character sofia">
    
</div>

</body>
</html>