<?php
if (!class_exists('db')) {
    class db{
        private $con;
        public $res;
        function __construct(){
            $this->con=new MySQLi("localhost","root","","db_sport");
        }
        function __destruct(){
            $this->con->close();
        }

        function query($sql){ 
            return $this->con->query($sql);
        }

        function sel($tbl,$where){
            $sql="SELECT * FROM $tbl WHERE $where";
            $this->res=$this->con->query($sql);
            return $this->res->num_rows>0;
        }

        // ฟังก์ชั่น INSERT (เพิ่มข้อมูล)
        function add($tbl,$col,$val){
            return $this->con->query("INSERT INTO $tbl($col) VALUES ($val)")===TRUE;
        }

        // ฟังก์ชั่น UPDATE (แก้ไขข้อมูล)
        function upt($tbl,$set,$where){
            return $this->con->query("UPDATE $tbl SET $set WHERE $where")===TRUE;
        }

        // ฟังก์ชั่น DELETE (ลบข้อมูล)
        function del($tbl,$where){
            return $this->con->query("DELETE FROM $tbl WHERE $where")===TRUE;
        }
        
        // ฟังก์ชั่น INSERT อีกแบบ คล้าย add แต่คืนผลลัพธ์ตรงๆ
        function ins($table, $fields, $values) {
            $sql = "INSERT INTO $table ($fields) VALUES ($values)";
            return $this->con->query($sql);
        }
    }
}

?>