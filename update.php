<?php 
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        // Validate input
        if (empty($_POST["uname"]) || empty($_POST["class"])) {
            throw new Exception("All fields are required.");
        }

        $fullname = trim($_POST["uname"]);
        $class = trim($_POST["class"]);

        // Create PDO connection
        $pdo = new PDO("mysql:host=localhost;dbname=user", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare and execute query
        $insert = "INSERT INTO students (fullname, class) VALUES (?, ?)";
        $stmt = $pdo->prepare($insert);
        $stmt->execute([$fullname, $class]);

        // Redirect after success
        header("Location: admin.php?success=1");
        exit;

    } catch (PDOException $e) {
        // Log real error (for developers)v
        error_log($e->getMessage());

        // Show generic message to user
        echo "Something went wrong while saving data.";

    } catch (Exception $e) {
        // Validation or general errors
        echo $e->getMessage();
    }

} else {
    echo "Invalid request.";
}
?>