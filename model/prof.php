<?php
namespace Prof;
use PDO;
require "config/db.php";

function InsertData($name, $email,$password) {
    global $pdo;
    $sql = "INSERT INTO prof (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':password', $password, PDO::PARAM_STR);
    $stmt->execute();
};
function SelectById2($id){
    global $pdo;
    $sql = "SELECT * FROM prof WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function SelectByName2($name) {
global $pdo;
$name = '%' . $name . '%';
$sql = "SELECT * FROM prof WHERE name LIKE :name";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':name', $name, PDO::PARAM_STR);
$stmt->execute();
$test = $stmt->fetch();
return $test;
};
function selectByEmail($email) {
    global $pdo;

    $sql = "SELECT * FROM prof WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $test = $stmt->fetch();
    return $test;
}

function UpdateData2($id, $name, $email, $password)
{
    global $pdo;
    $sql = "UPDATE prof SET name = :name, email = :email, password = :password WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':password', $password, PDO::PARAM_STR);
    $stmt->execute();
};
function DeleteData2($id){
    global $pdo;
    $sql = "DELETE FROM prof WHERE id =:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
};