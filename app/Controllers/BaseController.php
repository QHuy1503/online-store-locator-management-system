<?php 
class BaseController{
    /**
     * Description: 
     *      + path name: folderName.fileName
     *      + Lấy từ sau thư mục View
     */
     // echo '<pre>';
    // print_r($data);
    // echo '</pre>';

    const VIEW_FOLDER_NAME = './app/Views';
    const MODEL_FOLDER_NAME = './app/Models';

    protected function view($viewPath, array $data = []){
       
        foreach ($data as $key => $value){
            $$key = $value;     // cú pháp này có thể truyền dữ liệu từ controllers ra views
        }
        
        require (self::VIEW_FOLDER_NAME .'/'. str_replace('.', '/', $viewPath).'.php');
    }

    protected function model($modelPath){
        require (self::MODEL_FOLDER_NAME .'/'. $modelPath .'.php');
    }
}