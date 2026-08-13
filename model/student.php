<?php
namespace Student;
use PDO;
require "config/db.php";

function InsertData3($name, $email, $password)
{
    global $pdo;
    $sql = "INSERT INTO student (name) VALUES (:name)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->execute();
};
function selectById3($id)
{
    global $pdo;
    $sql = "SELECT * FROM student WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function selectByName3($name)
{
    global $pdo;
    $name = '%' . $name . '%';
    $sql = "SELECT * FROM student WHERE name LIKE :name";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function UpdateData3($id, $name)
{
    global $pdo;
    $sql = "UPDATE student SET name = :name WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->execute();
};
function DELETE3($id){
    global $pdo;
    $sql = "DELETE FROM student WHERE id =:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
};
