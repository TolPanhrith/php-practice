<?php
require_once __DIR__ . '/../Database/database.php';

function getAllMembers(PDO $pdo): array {
    return $pdo->query("SELECT * FROM members ORDER BY id DESC")->fetchAll();
}
function getMemberById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}
function createMember(PDO $pdo, array $d): void {
    $stmt = $pdo->prepare("INSERT INTO members (name, email, phone, class, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$d['name'], $d['email'], $d['phone'], $d['class'], $d['status']]);
}
function updateMember(PDO $pdo, int $id, array $d): void {
    $stmt = $pdo->prepare("UPDATE members SET name=?, email=?, phone=?, class=?, status=? WHERE id=?");
    $stmt->execute([$d['name'], $d['email'], $d['phone'], $d['class'], $d['status'], $id]);
}
function deleteMember(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$id]);
}
