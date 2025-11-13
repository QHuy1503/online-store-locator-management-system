<?php
class ProductController extends BaseController {

    private $productModel;

    public function __construct(){
        $this->model('ProductModel');
        $this->productModel = new ProductModel;
    }

    public function index(){
        $pageTitle = 'Trang chủ';
        
        $selectColumn = ['MaNCC', 'TenNCC'];
        $order = [
            'column'    => 'MaNCC', 
            'order'     => 'asc'
        ];

        $nhacc = $this->productModel->getAll($selectColumn, $order); 
        
        return $this->view('frontend.products.index', [
            // cú pháp gửi dữ liệu ra view
            'nhacc' => $nhacc
        ]); 
    }

    public function insert(){
        $data = [
            'TenNCC'    => 'Đại Lý WYWY',
            'SDT'       => '0987654321',
            'DiaChi'    => '12345 ABC Street'
        ];
        $this->productModel->insert($data);
    }

    public function update(){
        $key = [
            'column' => 'MaNCC',
            'value' => $_GET['id']
        ];

        $data = [
            'TenNCC'    => 'Đại Lý Wuang Wuy',
            'SDT'       => '0987654321',
            'DiaChi'    => '12345 Xyz Street, Rach Gia City, Kien Giang province'
        ];

        $this->productModel->update($key, $data);
    }

    public function delete(){
        $key = [
            'column'    => 'MaNCC',
            'value'     => $_GET['id']
        ];
        $this->productModel->delete($key);
    }

    public function findById(){
        $key = [
            'column'    => 'MaNCC',
            'value'     => $_GET['id']
        ];

        $product = $this->productModel->findById($key);
        echo '<pre>';
        print_r($product);
    }


}