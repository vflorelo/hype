<?php
$jobs_dir   = "/var/www/html/hype";
$jobs_array = array_diff(scandir($jobs_dir),array("..", ".",".git",".ipynb_checkpoints","css","images","js"));
natcasesort($jobs_array);
$xml_str    =   "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n".
                "<existing_jobs>\n";
if(is_dir($jobs_dir)){
    $xml_str .= "  <query_str>0</query_str>\n";
    foreach($jobs_array as $job_name){
        if( is_dir($job_name)){
            $xml_str .= "  <entry>\n".
                        "    <job_name>$job_name</job_name>\n".
                        "  </entry>\n";
            }
        }
    }
else{
    $xml_str      .= "  <query_str>1</query_str>\n";
    }
$xml_str .= "</existing_jobs>";
print $xml_str;
?>
