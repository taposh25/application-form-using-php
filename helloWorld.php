<?php
// Initialize variables for errors and success messaging
$errors = [];
$success_message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and collect input data
    $full_name       = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email           = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone           = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
    $position        = filter_input(INPUT_POST, 'position', FILTER_SANITIZE_SPECIAL_CHARS);
    $cover_letter    = filter_input(INPUT_POST, 'cover_letter', FILTER_SANITIZE_SPECIAL_CHARS);

    // 2. Validation
    if (empty($full_name)) {
        $errors[] = "Full Name is required.";
    }
    
    if (!$email) {
        $errors[] = "A valid Email Address is required.";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }
    
    if (empty($position)) {
        $errors[] = "Please select a position.";
    }

    // 3. Process the data if there are no errors
    if (empty($errors)) {
        // Here, you would typically save the data to a database or send an email.
        // For this example, we will just simulate a successful submission.
        
        $success_message = "Thank you, <strong>" . $full_name . "</strong>! Your application for the <strong>" . $position . "</strong> position has been submitted successfully.";
        
        // Clear form fields after successful submission
        $full_name = $email = $phone = $position = $cover_letter = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            padding: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="email"], select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            height: 120px;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background-color: #218838;
        }
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .success-box {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Application Form</h2>
    
    <?php if (!empty($success_message)): ?>
        <div class="success-box"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo isset($full_name) ? $full_name : ''; ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>">
        </div>

        <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="text" id="phone" name="phone" value="<?php echo isset($phone) ? $phone : ''; ?>">
        </div>

        <div class="form-group">
            <label for="position">Position Applied For *</label>
            <select id="position" name="position">
                <option value="">-- Select a Position --</option>
                <option value="Web Developer" <?php echo (isset($position) && $position == 'Web Developer') ? 'selected' : ''; ?>>Web Developer</option>
                <option value="UI/UX Designer" <?php echo (isset($position) && $position == 'UI/UX Designer') ? 'selected' : ''; ?>>UI/UX Designer</option>
                <option value="Project Manager" <?php echo (isset($position) && $position == 'Project Manager') ? 'selected' : ''; ?>>Project Manager</option>
            </select>
        </div>

        <div class="form-group">
            <label for="cover_letter">Cover Letter / Message</label>
            <textarea id="cover_letter" name="cover_letter"><?php echo isset($cover_letter) ? $cover_letter : ''; ?></textarea>
        </div>

        <button type="submit">Submit Application</button>
    </form>
</div>

</body>
</html>