<?php
class DetailStoreController extends BaseController {
    private $detailStoreModel;

    public function __construct(){
        $this->model('DetailStoreModel');
        $this->detailStoreModel = new DetailStoreModel;
    }

    public function index(){
        $id = $_GET['id'];
        $pageTitle = 'Chi Tiết Cửa Hàng';
        $list_cust = $this->detailStoreModel->getListCus($id);
        return $this->view('frontend.detail.index', [
            'pageTitle' => $pageTitle,
            'list_cust'  => $list_cust
        ]);
    }
    
    public function getRevenueData() {
        $id = $_GET['id'];
        $startDate = $_GET['start_date'];
        $endDate = $_GET['end_date'];

        $revenueData = $this->detailStoreModel->getRevenueByDateRange($id, $startDate, $endDate);

        echo json_encode($revenueData);
    }

    public function getLoaiSP() {
        $id = $_GET['id'];
        $startDate = $_GET['start_date'];
        $endDate = $_GET['end_date'];
        $loaiSP = $this->detailStoreModel->getLoaiSP($id, $startDate, $endDate);
        echo json_encode($loaiSP);
    }
    
    public function getSalesByLoaiSP(){
        $id = $_GET['id'];
        $loaiSP = $_GET['loaiSP'];
        $startDate = $_GET['start_date'];
        $endDate = $_GET['end_date'];
        $salesByLoaiSP = $this->detailStoreModel->getSalesByLoaiSP($id, $loaiSP, $startDate, $endDate);
        echo json_encode($salesByLoaiSP);
    }

    public function getBillDetails() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['MaHD'])) {
            $maHD = $_POST['MaHD'];
            $billDetails = $this->detailStoreModel->getBillDetailsByMaHD($maHD); 
            echo json_encode($billDetails);
        }
    }

    public function filterByDate() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $selectedDate = isset($_POST['date']) ? $_POST['date'] : null;
            $mach = $_POST['mach'];
            
            if (empty($selectedDate)) {
                $bills = $this->detailStoreModel->getListBill($mach); 
            } else {
                $bills = $this->detailStoreModel->getBillsByDate($selectedDate, $mach); 
            }
            echo json_encode($bills);
        }
    }

    public function exportExcel(){
        $mach = $_POST['mach'];
        $date = isset($_POST['date']) ? $_POST['date'] : null;

        $info_bill = $this->detailStoreModel->getInfoBill($mach, $date);
        echo json_encode($info_bill);
    }


}