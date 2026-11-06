<?php
$uuid_str = uniqid();
$xml_str  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n".
            "<uuid>\n".
            "  <uuid_str>$uuid_str</uuid_str>\n".
            "</uuid>\n";
print $xml_str;
?>

