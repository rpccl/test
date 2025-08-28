<?php
session_start();
require_once '../config/db_connect.php';

function isTeacher() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
        header("Location: ../index.php");
        exit;
    }
}
isTeacher();

$quizzes = $pdo->prepare("SELECT * FROM quizzes WHERE teacher_id = ?");
$quizzes->execute([$_SESSION['user_id']]);
$quizzes = $quizzes->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <main class="container mx-auto p-4" role="main">
        <section aria-labelledby="teacher-dashboard-heading">
            <h2 id="teacher-dashboard-heading" class="text-xl font-bold">Teacher Dashboard</h2>
            <p>Welcome, Teacher!</p>
            <a href="create_quiz.php" class="text-blue-600 underline">Create New Quiz</a>
            <h3 class="text-lg font-bold mt-4">Your Quizzes</h3>
            <table class="w-full border-collapse border">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">Title</th>
                        <th class="border p-2">Organization</th>
                        <th class="border p-2">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quizzes as $quiz): ?>
                        <tr>
                            <td class="border p-2"><a href="edit_quiz.php?id=<?php echo $quiz['id']; ?>" class="text-blue-600 underline"><?php echo htmlspecialchars($quiz['title']); ?></a></td>
                            <td class="border p-2"><?php echo htmlspecialchars($quiz['organization']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($quiz['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>