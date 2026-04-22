<?php

require_once "../../config/database.php";

$imageName = null;

if(!empty($_FILES['image']['name'])){

    $imageName = '' . time() . '_' . basename($_FILES['image']['name']);

    $uploadDir = __DIR__ . "/../../public/uploads/eventos/";

    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    if(!move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $uploadDir . basename($imageName)
    )){
        die("Error al mover archivo");
    }
}

// 🔥 UPDATE
if(isset($_POST['id']) && $_POST['id']){

    if($imageName){
        $stmt = $pdo->prepare("
        UPDATE posts SET
        title=?,slug=?,content=?,excerpt=?,image=?,event_date=?,allow_registration=?
        WHERE id=?
        ");

        $stmt->execute([
            $_POST['title'],
            $_POST['slug'],
            $_POST['content'],
            $_POST['excerpt'],
            $imageName,
            $_POST['event_date'],
            isset($_POST['allow_registration']) ? 1 : 0,
            $_POST['id']
        ]);
    }else{
        $stmt = $pdo->prepare("
        UPDATE posts SET
        title=?,slug=?,content=?,excerpt=?,event_date=?,allow_registration=?
        WHERE id=?
        ");

        $stmt->execute([
            $_POST['title'],
            $_POST['slug'],
            $_POST['content'],   // ✔ ahora sí coincide
            $_POST['excerpt'],   // ✔ ahora sí coincide
            $_POST['event_date'],
            isset($_POST['allow_registration']) ? 1 : 0,
            $_POST['id']
        ]);
    }

}else{

    // 🔥 INSERT
    $stmt = $pdo->prepare("
    INSERT INTO posts
    (type,title,slug,content,excerpt,image,event_date,allow_registration,active)
    VALUES (?,?,?,?,?,?,?,?,1)
    ");

    $stmt->execute([
        $_POST['type'],
        $_POST['title'],
        $_POST['slug'],
        $_POST['content'],
        $_POST['excerpt'],
        $imageName,
        $_POST['event_date'],
        isset($_POST['allow_registration']) ? 1 : 0
    ]);
}

header("Location: index.php");
exit;
