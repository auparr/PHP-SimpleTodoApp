<?php

define("FILE_PATH", __DIR__."/todo.json");

include "lib/addTask.php";
include "lib/removeTask.php";
include "lib/readTask.php";
include "lib/finishTask.php";


function main(){

    echo<<<main
    +-----------------------------------------------------------------------+
    |                                                                       |
    |>                             ToDo List                               <|
    |                                                                       |
    +-----------------------------------------------------------------------+
    main.PHP_EOL;

    readTask();

    echo PHP_EOL."(1)Tambah (2)Centang (3)Hapus (4)Exit: ";
    $option = (int)trim(fgets(STDIN));

    switch($option){
        case 1: addTask(); main(); break;
        case 2: finishTask(); main(); break;
        case 3: removeTask(); main(); break;
        case 4: break;
        default: echo"Error: Invalid input.".PHP_EOL; main(); 
    }
    

}

main();