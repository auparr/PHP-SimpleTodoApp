<?php

/*
    seharusnya, finishTask itu runtutannya gini:
    1. ambil data dari json
    2. ubah json ke array
    3. user kasih pilihan, centang 1 atau beberapa (berdasarkan id tugas)
    4. ubah status isFinish tugas menjadi true khusus tugas yg dicentang
    5. ubah array ke json
    6. update file menjadi json baru

*/
function finishTask(){
    $data = file_get_contents(FILE_PATH);
    if(empty($data) == true or ($data === false)) die("Error wok");
    $data_arr = json_decode($data, true);

    opsi:
    echo "pilih opsi (1)satu tugas (2) beberapa tugas : ";
    $option = (int) fgets(STDIN);

    switch($option){
        case 1:
            echo "Masukkan id tugas yang mau dicentang: ";
            $id = (int) fgets(STDIN);

            foreach($data_arr as &$data){
                if ($data['id'] == $id){
                    $data['isFinish'] = true;
                    break;
                }
            }
            break;
        case 2:
            echo "Masukkan beberapa tugas yang mau dicentang (ex:1 2 3): ";
            $ids = trim(fgets(STDIN));
            $ids = explode(" ", $ids);

            foreach($data_arr as &$data){
                if(in_array($data['id'], $ids)){
                   $data['isFinish'] = true;
                }
            }
            break;
        default: goto opsi;
    }
    $json = json_encode($data_arr, JSON_PRETTY_PRINT); 
    if(file_put_contents(FILE_PATH, $json)) echo "Tugas tercentang\n\n"; 
    else echo "Error: file gagal terupdate";

}