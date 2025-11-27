<?php

/**
 * Serve folder /student in Laragon and open in browser
 *
 * Start coding in /student
 *
*/

echo "Hi, student";



/* Delete this line and the last line to run Random Pet Simulation just for fun!

require_once "Pet.php";

$bobby = new Pet("Bobby");
$actions = ['feed', 'play', 'tick'];

echo "<h2>Random Pet Simulation</h2>";

echo "<ol>";
for ($i = 1; $i <= 10; $i++) {

    echo "<li>";

    $action = $actions[array_rand($actions)];
    echo "<p>Trying to <em>$action</em>...</p>";

    try {
        $bobby->$action();

        echo "<p>";
        $bobby->printInfo();
        echo "</p>";

    } catch (Exception $e) {
        echo "<p style='color:red;'><strong>Oh no!</strong> {$e->getMessage()}</p>";
        break;
    } finally {
        echo "</li>";
    }
}
echo "</ol>";

*/