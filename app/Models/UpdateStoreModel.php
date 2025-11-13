<?php
class UpdateStoreModel extends Database {
    protected $connect;

    public function __construct(){
        $this->connect = $this->connect();
    }

    public function updateStore($MaCH, $TenCH, $DiaChi, $SDT, $KinhDo, $ViDo, $HinhAnh) { 
        $sql = "UPDATE cuahang SET TenCH = ?, DiaChi = ?, SDT = ?, KinhDo = ?, ViDo = ?, HinhAnh = ? WHERE MaCH = ?";
        $stmt = $this->connect->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("sssssss", $TenCH, $DiaChi, $SDT, $KinhDo, $ViDo, $HinhAnh, $MaCH);
            
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}