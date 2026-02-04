<?php

function readTask(){
    $data = file_get_contents(FILE_PATH);
    $data_array = json_decode($data, true);
    if(empty($data_array)) {
        echo ("Belum ada tugas yang diinput\n");
        return;
    }

    $rows = "";
    foreach($data_array as $task){
        $rows .= sprintf("| %-2d | %-38s | %-6s | %-14s |\n",
        $task['id'],
          $task['task'], 
          $task['isFinish'] == true? "selesai" : "belum", 
          $task['deadline']);
    }
    $rows = rtrim($rows);
    
    echo <<< tasks
    | ID | Tugas                                  | Status | Deadline       |
    -------------------------------------------------------------------------
    $rows
    -------------------------------------------------------------------------
    tasks;
}
