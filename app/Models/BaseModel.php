<?php
class BaseModel extends Database {
    
    protected $connect;
 
    public function __construct(){
        $this->connect = $this->connect();
    }

    public function all($table, $select = ['*'], $orderBys = [], $limit = 15){
        $colums = implode(',', $select);
        $orderByString = implode(' ', $orderBys);

        if ($orderByString){
            $sql = "SELECT ${colums} FROM ${table} ORDER BY ${orderByString} LIMIT ${limit}";
        } else {
            $sql = "SELECT ${colums} FROM ${table} LIMIT ${limit}";
        }

        $query = $this->_query($sql);

        $data = [];

        while($row = mysqli_fetch_assoc($query)){
            array_push($data, $row);
        }
        return $data;
    }

    public function find($table, $key){
        $keyValue = implode(' = ', $key);
        // die($keyValue);
        $sql = "SELECT * FROM ${table} WHERE ${keyValue} LIMIT 1";
        // die($sql);
        $query = $this->_query($sql);
        $data = [];

        while($row = mysqli_fetch_assoc($query)){
            array_push($data, $row);
        }
        return $data;
    }

    public function insertToTb($table, $data = []){
        $columns = implode(',', array_keys($data));
        
        $newValues = array_map(function($value){
            return "'".$value."'";
        }, array_values($data));

        $newValues = implode(',', $newValues);
        
        echo $table;
        echo '<pre>';;
        print_r($data);

        $sql = "INSERT INTO ${table}(${columns}) VALUES (${newValues})";
        $this->_query($sql);
    }

    public function updateToTb($table, $key, $data){
        $dataSet = [];
        foreach($data as $i => $value){
            array_push($dataSet, "${i} = '${value}'");
        }

        $keyValue = implode(' = ', $key);

        $dataSetString = implode(' , ', $dataSet);

        $sql = "UPDATE ${table} SET ${dataSetString} WHERE ${keyValue}";
        $this->_query($sql);
    }

    public function deleteFrTb($table, $key){
        $keyValue = implode(' = ', $key);

        $sql = "DELETE FROM ${table} WHERE ${keyValue}";
        $this->_query($sql);
    }

    private function _query($sql){
        return mysqli_query($this->connect, $sql);
    }
}