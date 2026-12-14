<?php
$name = $_POST["name"] ?? "";
$safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");

echo "Здравствуйте, " . $safeName . "!";