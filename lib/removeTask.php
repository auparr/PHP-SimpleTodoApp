<?php

/*
Cara menghapus task, urutannya seharusnya adalah:
1. minta user input hapus 1 task atau semua task
2. buka data jsonnya
3. ubah json menjadi array

- kalo hapus 1:
4. dari array itu, cari task yg memiliki id yang mau diganti dan buat flag penanda
5. looping array dan masukin ke array baru kecuali yg punya flag tadi
6. array baru tadi ubah ke json
7. jsonnya masukin todo.json

- kalo hapus semua:
4. tinggal push null ke json

*/
function removeTask(){

    $old_data = file_get_contents(FILE_PATH);
    if($old_data === false) die("Tidak bisa membuka file data.");
    if(empty($old_data)) die("tidak ada task");
    $old_data = json_decode($old_data,true);

    opsi: 
    echo "Pilih opsi hapus (1)satu task (2)semua : ";
    $option = (int) fgets(STDIN);

    
    switch($option){
        case 1:
            echo "Pilih id task yang mau dihapus: ";
            $flag_id = (int)fgets(STDIN);
            
            $new_data = [];
            $curr_id = 1;
            foreach($old_data as $data){
                if($data['id'] != $flag_id){
                    $data['id'] = count($new_data) + 1;
                    $new_data[] = $data; 
                    }
                $curr_id++;
            }

            $new_data = json_encode($new_data, JSON_PRETTY_PRINT);

            if(file_put_contents(FILE_PATH, $new_data)) echo "Data berubah\n";
            else echo "Error: file gagal terupdate";
            break;
        allValidation:
        case 2:
            echo "Anda yakin menghapus semua data tugas(y/n)? ";
            $input = strtolower(trim(fgets(STDIN)));
            switch($input){
                case 'y':
                    $new_data = json_encode([]);
                    if(file_put_contents(FILE_PATH, $new_data)) echo "Data berubah\n";
                    else echo "Error: file gagal terupdate\n";
                    break;
                case 'n':
                    echo "ok";
                    break;
                default:
                    echo "Error: invalid input".PHP_EOL;
                    goto allValidation;
            }
        break;
        default: echo "Invalid input.".PHP_EOL; goto opsi;
    }
}