<!DOCTYPE html>
<html>
<head>
    <title>Simple Registration Form</title>
</head>
<body>
    <h2>Registration Form</h2>

    <?php
    // Initialize variables
    $firstName = $age = $goal = "";
    $error = "";

    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Validation: ensure no empty fields
        if (empty($_POST["firstname"]) || empty($_POST["age"]) || empty($_POST["goal"])) {
            $error = "All fields are required.";
        } else {
            // Get and sanitize user inputs
            $firstName = htmlspecialchars($_POST["firstname"]);
            $age = htmlspecialchars($_POST["age"]);
            $goal = htmlspecialchars($_POST["goal"]);

            // Display output message
            echo "<h3>Form Submitted Successfully!</h3>";
            echo "<p>You are <strong>$firstName</strong>, a <strong>$age</strong>-year-old student. Your goal in life is <strong>$goal</strong>.</p>";
        }
    }
    ?>

    <!-- Display error message if any -->
    <?php if (!empty($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

    <!-- Registration Form -->
    <form method="POST" action="">
        <label for="firstname">First Name:</label><br>
        <input type="text" name="firstname" id="firstname" value="<?php echo $firstName; ?>"><br><br>

        <label for="age">Age:</label><br>
        <input type="number" name="age" id="age" value="<?php echo $age; ?>"><br><br>

        <label for="goal">Goal in Life:</label><br>
        <!-- You can change this to a text input or dropdown -->
        <select name="goal" id="goal">
            <option value="">--Select a Goal--</option>
            <option value="to become successful">To become successful</option>
            <option value="to help others">To help others</option>
            <option value="to travel the world">To travel the world</option>
            <option value="to be happy">To be happy</option>
        </select><br><br>

        <input type="submit" value="Submit">
    </form>

    <hr>
    <p><em>Note:</em> This form uses the POST method and does not require a database.</p>
</body>
</html>


