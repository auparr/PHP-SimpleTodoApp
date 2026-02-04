<?php

/* untuk menambah atau append data ke dalam todo.json, langkah2nya adalah:

1.  membuat data baru yang mau ditambahkan
2. mengambil data dari json
3. mengubah json menjadi array
4. menambah data baru ke array
5. mengubah array ke json
6. mengubah file json

*/
function addTask(){
    echo "Tugas Baru: ";
    $new_task = trim(fgets(STDIN));
    echo "Deadline: ";
    $dead_line = trim(fgets(STDIN));

    $old_data = file_get_contents(FILE_PATH);

    if($old_data === false) echo "Tidak bisa membuka file JSON".PHP_EOL;

    $old_data = json_decode($old_data, true);

    $max_id = function($old_data): int
    { 
        if(empty($old_data)){
            return 1;
        }

        $max = 0;
        foreach ($old_data as $data) {
            if ($data['id'] > $max) {
                $max = $data['id'];
            }
        }

        return $max + 1;
    };

    // echo $max_id($old_data);
    $new_data = [
        "id" => $max_id($old_data),
        "task" => $new_task,
        "deadline" => $dead_line,
        "isFinish" => false
    ];

    $old_data[] = $new_data;

    $json = json_encode($old_data, JSON_PRETTY_PRINT);

    if(file_put_contents(FILE_PATH, $json) !== false) echo "Tugas berhasil ditambah.\n\n";
    else die("Cannot update JSON data.");

}