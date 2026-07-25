<?php
header("Content-Type: application/json");
require_once "config.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM faqs ORDER BY id ASC";
        $result = $conn->query($sql);
        $faqs = [];
        while ($row = $result->fetch_assoc()) {
            $faqs[] = $row;
        }
        echo json_encode($faqs);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);

        if (isset($data['action']) && $data['action'] === 'delete') {
            $id = intval($data['id']);
            $stmt = $conn->prepare("DELETE FROM faqs WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Data berhasil dihapus"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal menghapus data"]);
            }
        } elseif (isset($data['id']) && !empty($data['id'])) {
            $id = intval($data['id']);
            $question = $data['question'];
            $answer = $data['answer'];
            $category = $data['category'];

            $stmt = $conn->prepare("UPDATE faqs SET question = ?, answer = ?, category = ? WHERE id = ?");
            $stmt->bind_param("sssi", $question, $answer, $category, $id);
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Data berhasil diperbarui"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal memperbarui data"]);
            }
        } else {
            $question = $data['question'];
            $answer = $data['answer'];
            $category = $data['category'];

            $stmt = $conn->prepare("INSERT INTO faqs (question, answer, category) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $question, $answer, $category);
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "FAQ berhasil ditambahkan"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal menambah data"]);
            }
        }
        break;
}

$conn->close();
?>