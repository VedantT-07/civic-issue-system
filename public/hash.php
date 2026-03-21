<?php
$hash = '$2y$10$nm4kh2Bpfb3.egEzTWI9hOLM8Jv4KkCNqJTBNW.YGO4CSxUuTTs2e';
$result = password_verify("admin123", $hash);
echo $result ? "MATCH" : "NO MATCH";
?>