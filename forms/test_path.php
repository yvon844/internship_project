<?php
echo "Current Folder: " . __DIR__ . "<br>";
echo "Looking for processes folder...<br>";

if (is_dir('../processes')) {
    echo "<b style='color:green'>FOUND IT!</b> Folder is named: <b>processes</b>";
} elseif (is_dir('../process')) {
    echo "<b style='color:green'>FOUND IT!</b> Folder is named: <b>process</b>";
} else {
    echo "<b style='color:red'>NOT FOUND.</b> Check if your folder is inside 'skillink' or elsewhere.";
}
?>