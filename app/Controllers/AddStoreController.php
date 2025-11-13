<?php
class AddStoreController extends BaseController {
    private $addStoreModel;

    public function __construct(){
        $this->model('AddStoreModel');
        $this->addStoreModel = new AddStoreModel;
    }

    public function addStore(){
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tenCuaHang = $_POST['tencuahang'];
            $diaChi = $_POST['diachi'];
            $sdt = $_POST['sdt'];
            $kinhdo = $_POST['kinhdo'];
            $vido = $_POST['vido'];
            $hinhanh = $_POST['hinhanh'];

            $check = $this->addStoreModel->addStore($tenCuaHang, $diaChi, $sdt, $kinhdo, $vido, $hinhanh);

            if ($check) {
                $msg = true;
                header("Location: http://localhost/DeTaiHTTTDL_TestMap/index.php?controller=addStore&action=showMap");
            } else {
                $msg = false;
                return $this->view('frontend.home.home', ['msg' => $msg]);
            }
        }
    }

    public function showMap() {
        // Lấy danh sách cửa hàng từ cơ sở dữ liệu
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $store = $this->addStoreModel->getStore($id);
            $stores = $this->addStoreModel->getStores();
            return $this->view('frontend.home.update', [
                'store' => $store,
                'stores' => $stores
            ]);
        } else {
            $stores = $this->addStoreModel->getStores();
            return $this->view('frontend.home.home', ['stores' => $stores]);    
        }
    }

}

