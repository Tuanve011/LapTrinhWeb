<?php
require_once "lib/db.php";
class BrandModel
{
    private mysqli $conn;
    public function __construct()
    {
        $this->conn = dbConnect();
    }
     public function getAll()
    {
        try{
            $sql = "SELECT * FROM NinhTuanVe_brands";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);

        }catch (mysqli_sql_exception $e){
            echo "loi lay danh sach category".$e->getMessage();
            return [];

        }
    }
     public function getActive()
    {
        try{
            $sql = "SELECT * FROM NinhTuanVe_brands WHERE trash = 0 AND status = 1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);

        }catch (mysqli_sql_exception $e){
            echo "loi lay danh sach category".$e->getMessage();
            return [];
            
        }
    }
    public function getTrash()
    {
        try{
            $sql = "SELECT * FROM NinhTuanVe_brands WHERE status=1";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);

        }catch (mysqli_sql_exception $e){
            echo "loi lay danh sach category".$e->getMessage();
            return [];
            
        }
    }
     public function getById($id)
    {
        try{
            $sql = "SELECT* FROM NinhTuanVe_brands WHERE brand_id=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",$id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        }catch (mysqli_sql_exeption $e){
            echo "loi lay thong tin brand:".$e->getMessage();
            return null;
        }
    }
     public function getSlug($slug)
    {
        try{
            $sql = "SELECT* FROM NinhTuanVe_brands WHERE slug=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s",$slug);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        }catch (mysqli_sql_exeption $e){
            echo "loi lay thong tin brand:".$e->getMessage();
            return null;
        }
    }
     public function remove($id)
    {
        try{
            $sql = "DELETE FROM NinhTuanVe_brands WHERE brand_id=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",$id);
            return $stmt->execute();
        }catch (mysqli_sql_execption $e){
            echo "loi xoa brand:".$e->getMessage();
            return false;
        }
    }
      public function softDelete($id)
    {
        try{
            $sql = "UPDATE NinhTuanVe_brands SET trash= 1 WHERE brand_id=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",$id);
            return $stmt->execute();
        }catch (mysqli_sql_exeption $e){
            echo "loi xoa brand:".$e->getMessage();
            return false;
        }
    }
     public function restore($id)
    {
        try{
            $sql = "UPDATE NinhTuanVe_brands SET trash = 0 WHERE brand_id=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",$id);
            return $stmt->execute();
        }catch (mysqli_sql_exeption $e){
            echo "loi khoi phuc brand:".$e->getMessage();
            return false;
        }
    }
    public function update($id,$data)
    {
        try{
            $sql = "UPDATE NinhTuanVe_brands SET brand_name=?, trash= ?,slug=?,status=? WHERE brand_id=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param(
                "sisii",
                $data['brand_name'],
                $data['trash'],
                $data['slug'],
                $data['status'],
                $id
            );
            return $stmt->execute();
        }catch (mysqli_sql_exeption $e){
            echo "loi cap nhat brand:".$e->getMessage();
            return false;
        }
    }
    public function insert($data)
    {
       try{
            $sql = "INSERT INTO NinhTuanVe_brands (brand_name,slug,trash,status)VALUES(?,?,?,?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param(
                "ssii",
                $data['brand_name'],
                $data['trash'],
                $data['slug'],
                $data['status'],
              
            );
            return $stmt->execute();
            return $this->conn->insert_id;
        }catch (mysqli_sql_exeption $e){
            echo "loi them brand:".$e->getMessage();
            return false;
        }

    }



    







}



?>