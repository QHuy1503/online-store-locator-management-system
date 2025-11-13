<?php
class DeleteStoreModel extends Database {
    protected $connect;
 
    public function __construct(){
        $this->connect = $this->connect();
    }

    public function deleteStore($id) {
        $sql = "DELETE FROM cuahang WHERE MaCH = ?";
        $stmt = $this->connect->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $id);
            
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