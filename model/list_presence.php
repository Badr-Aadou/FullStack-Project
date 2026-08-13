<?php
namespace List_presence;
use PDO;
require "config/db.php";

function insertData($date, $id_prof, $id_student, $id_present) {
    global $pdo;
    $sql = "INSERT INTO list_presence (date, id_prof, id_student, id_present) VALUES (:date, :id_prof, :id_student, :id_present)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt->bindParam(':id_prof', $id_prof, PDO::PARAM_STR);
    $stmt->bindParam(':id_student', $id_student, PDO::PARAM_STR);
    $stmt->bindParam(':id_present', $id_present, PDO::PARAM_STR);
    $stmt->execute();
};
function SelectByIdName($id) {
    global $pdo;
    $sql = "SELECT * FROM list_presence WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function selectByProfId($ProfId)
{
    global $pdo;
    $ProfId = '%' . $ProfId . '%';
    $sql = "SELECT * FROM list_presence WHERE id_prof = :id_prof";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_prof', $ProfId, PDO::PARAM_INT);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};

function selectByDate($date)
{
    global $pdo;
    $sql = "SELECT * FROM list_presence WHERE date = :date";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};

function selectByProfIdAndDate($date, $ProfId)
{
    global $pdo;
    $sql = "SELECT * FROM list_presence WHERE date = :date And id_prof = :ProfId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt->bindParam(':ProfId', $prof_id, PDO::PARAM_INT);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function UpdateData($id, $date, $id_prof, $id_student, $id_present) {
    global $pdo;
    $sql = "UPDATE list_presence
        SET date = :date,
        id_present = :id_present,
        id_student = :id_student,
        id_prof = :id_prof  
        WHERE id = :id ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_prof', $id_prof, PDO::PARAM_STR);
    $stmt->bindParam(':id_student', $id_student, PDO::PARAM_STR);
    $stmt->bindParam(':id_present', $id_present, PDO::PARAM_STR);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt->execute();
};
function DeleteData($id){
    global $pdo;
    $sql = "DELETE FROM list_presence WHERE id =:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
};
