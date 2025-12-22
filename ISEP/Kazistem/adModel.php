<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/db(Kazistem).php";

function getAdById($id) {
    $db = getDatabase();
    $sql = "SELECT * FROM ad WHERE id = ?";
    $query = $db->prepare($sql);
    $query->execute([$id]);
    return $query->fetch(PDO::FETCH_ASSOC);
}

function getAdPictures($ad_id) {
    $db = getDatabase();
    $sql = "SELECT picture_path FROM Picture WHERE ad_id = ?";
    $query = $db->prepare($sql);
    $query->execute([$ad_id]);
    return $query->fetchAll(PDO::FETCH_COLUMN); // retourne un tableau simple de chemins
}