<?php
require_once 'condb.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single student
            $id = $_GET['id'];
            $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
            $stmt->execute([$id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($student) {
                echo json_encode($student);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Student not found"]);
            }
        } else {
            // Get all students
            $stmt = $conn->query("SELECT * FROM students");
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($students);
        }
        break;

    case 'POST':
        // Create student
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['first_name']) && !empty($data['last_name'])) {
            $sql = "INSERT INTO students (first_name, last_name, phone, email, faculty) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            try {
                $stmt->execute([
                    $data['first_name'],
                    $data['last_name'],
                    $data['phone'] ?? null,
                    $data['email'] ?? null,
                    $data['faculty'] ?? null
                ]);
                http_response_code(201);
                echo json_encode(["message" => "Student created successfully", "id" => $conn->lastInsertId()]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["message" => "Failed to create student", "error" => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Missing required fields (first_name, last_name)"]);
        }
        break;

    case 'PUT':
        // Update student
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Check if student exists
            $stmt = $conn->prepare("SELECT student_id FROM students WHERE student_id = ?");
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode(["message" => "Student not found"]);
                break;
            }

            $fields = [];
            $values = [];
            foreach (['first_name', 'last_name', 'phone', 'email', 'faculty'] as $field) {
                if (isset($data[$field])) {
                    $fields[] = "$field = ?";
                    $values[] = $data[$field];
                }
            }

            if (empty($fields)) {
                http_response_code(400);
                echo json_encode(["message" => "No fields to update"]);
                break;
            }

            $values[] = $id;
            $sql = "UPDATE students SET " . implode(", ", $fields) . " WHERE student_id = ?";
            $stmt = $conn->prepare($sql);
            try {
                $stmt->execute($values);
                echo json_encode(["message" => "Student updated successfully"]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["message" => "Failed to update student", "error" => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Missing student ID"]);
        }
        break;

    case 'DELETE':
        // Delete student
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
            try {
                $stmt->execute([$id]);
                if ($stmt->rowCount() > 0) {
                    echo json_encode(["message" => "Student deleted successfully"]);
                } else {
                    http_response_code(404);
                    echo json_encode(["message" => "Student not found"]);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["message" => "Failed to delete student", "error" => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Missing student ID"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
        break;
}
?>
