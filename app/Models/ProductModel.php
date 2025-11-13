<!-- <h1>CMM</h1> -->
<?php
class ProductModel extends BaseModel {
    const TABLE = 'nhacc';

    public function getAll($select = ['*'], $orderBy = [], $limit = 15){
        return $this->all(self::TABLE, $select , $orderBy, $limit);
    }

    public function findById($key = []){
        return $this->find(self::TABLE, $key);
    }

    public function insert($data){
        $this->insertToTb(self::TABLE, $data);
    }

    public function update($key, $data){
        $this->updateToTb(self::TABLE, $key, $data);
    }

    public function delete($key){
        $this->deleteFrTb(self::TABLE, $key);
    }

    
}