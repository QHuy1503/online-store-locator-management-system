<?php
class AddStoreModel extends Database{
    const TABLE = 'cuahang';

    protected $connect;
 
    public function __construct(){
        $this->connect = $this->connect();
    }

    public function addStore($tenCuaHang, $diaChi, $sdt, $kinhdo, $vido, $hinhanh) {
        $sql = "INSERT INTO cuahang (TenCH, DiaChi, SDT, KinhDo, ViDo, HinhAnh) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->connect->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ssssss", $tenCuaHang, $diaChi, $sdt, $kinhdo, $vido, $hinhanh);
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function getStores() {
        $sql = "SELECT * FROM cuahang";
        $stmt = $this->connect->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $stores = [];

        while ($row = $result->fetch_assoc()) {
            $stores[] = $row;
        } 

        if (!empty($stores)) {
            return $stores; 
        } 
        return false;
    }

    public function getStore($id) {
        $sql = "SELECT * FROM cuahang WHERE MaCH = ?";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            return $row;
        } 
        return false;
    }

    private function _query($sql){
        return mysqli_query($this->connect, $sql);
    }

}