<?php
namespace Admin;
use PDO;


require "config/db.php";

function insert($name, $email, $password)
{
    global $pdo;
    $sql = "INSERT INTO Admin (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':password', $password, PDO::PARAM_STR);
    $stmt->execute();
};
function selectById($id)
{
    global $pdo;
    $sql = "SELECT * FROM Admin WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function selectByName($name)
{
    global $pdo;
    $name = '%' . $name . '%';
    $sql = "SELECT * FROM Admin WHERE name LIKE :name";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function selectByEmail($email)
{
    global $pdo;
    $name = '%' . $email . '%';
    $sql = "SELECT * FROM Admin WHERE email LIKE :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $test = $stmt->fetch();
    return $test;
};
function UPDATE($id, $name, $email, $password)
{
    global $pdo;
    $sql = "UPDATE Admin SET name = :name, email = :email, password = :password WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':password', $password, PDO::PARAM_STR);
    $stmt->execute();
};
function DELETE($id){
    global $pdo;
    $sql = "DELETE FROM Admin WHERE id =:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
};



