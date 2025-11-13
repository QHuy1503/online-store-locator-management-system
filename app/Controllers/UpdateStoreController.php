<?php
class UpdateStoreController extends BaseController {
    private $updateStoreModel;


    public function __construct(){
        $this->model('UpdateStoreModel');
        $this->updateStoreModel = new UpdateStoreModel;
    }

    public function updateStore() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $MaCH = $_POST['macuahang'];
            $TenCH = $_POST['tencuahang_update'];
            $DiaChi = $_POST['diachi_update'];
            $SDT = $_POST['sdt_update'];
            $KinhDo = $_POST['kinhdo_update'];
            $ViDo = $_POST['vido_update'];
            $HinhAnh = $_POST['hinhanh_update'];

            $check = $this->updateStoreModel->updateStore($MaCH, $TenCH, $DiaChi, $SDT, $KinhDo, $ViDo, $HinhAnh);

            if ($check == true) {
                $msg_update = true;
                header("Location: http://localhost/DeTaiHTTTDL_TestMap/index.php?controller=addStore&action=showMap");
            } else {
                $msg_update = false;
                return $this->view('frontend.home.home', ['msg_update' => $msg_update]);
            }
        }
    }
    
}