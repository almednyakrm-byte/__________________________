<?php
/**
 * نموذج categories
 * التعامل مع قاعدة البيانات (CRUD)
 */
class CategoriesModel {
    private $conn;
    private $table = 'categories';

    public function __construct($db) {
        $this->conn = $db;
    }

    // الحصول على جميع السجلات
    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $result = mysqli_query($this->conn, $query);
        $rows = [];
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    // الحصول على سجل بواسطة ID
    public function getById($id) {
        $id = intval($id);
        $query = "SELECT * FROM " . $this->table . " WHERE id = $id";
        $result = mysqli_query($this->conn, $query);
        return mysqli_fetch_assoc($result);
    }

    // إضافة سجل جديد
    public function create($data) {
        $columns = implode(", ", array_keys($data));
        $values = "'" . implode("', '", array_map([$this->conn, 'real_escape_string'], array_values($data))) . "'";
        $query = "INSERT INTO " . $this->table . " ($columns) VALUES ($values)";
        return mysqli_query($this->conn, $query);
    }

    // تحديث سجل
    public function update($id, $data) {
        $set = "";
        foreach($data as $key => $value) {
            $set .= "$key = '" . mysqli_real_escape_string($this->conn, $value) . "', ";
        }
        $set = rtrim($set, ", ");
        $query = "UPDATE " . $this->table . " SET $set WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }

    // حذف سجل
    public function delete($id) {
        $id = intval($id);
        $query = "DELETE FROM " . $this->table . " WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }
}
?>