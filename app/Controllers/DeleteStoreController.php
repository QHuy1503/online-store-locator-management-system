<?php

class DeleteStoreController extends BaseController {
    private $deleteStoreModel;


    public function __construct(){
        $this->model('DeleteStoreModel');
        $this->deleteStoreModel = new DeleteStoreModel;
    }

    public function deleteStore() {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $id = $_GET['id'];
            $check = $this->deleteStoreModel->deleteStore($id);
            if ($check) {
                $mess_delete = true;
                header("Location: http://localhost/DeTaiHTTTDL_TestMap/index.php?controller=addStore&action=showMap");
            } else {
                $mess_delete = false;
                return $this->view('frontend.home.home', ['mess_delete' => $mess_delete]);
            }
        }
    }
}