<?php
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$submitted = ($_SERVER["REQUEST_METHOD"] === "POST");
$errors = [];
$today = new DateTimeImmutable("today");
$cutoffDate = $today->modify("-18 years");
$maxDob = $cutoffDate->format("Y-m-d");

$name = $email = $phone = $dob = $gender = $course = $address = "";

if ($submitted) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($name === "") $errors[] = "Please enter your full name.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
    if (!preg_match("/^[0-9]{10}$/", $phone)) $errors[] = "Phone number must contain exactly 10 digits.";
    if ($dob === "") {
        $errors[] = "Please select your date of birth.";
    } else {
        $dobDate = DateTimeImmutable::createFromFormat("!Y-m-d", $dob);
        if (!$dobDate || $dobDate->format("Y-m-d") !== $dob) {
            $errors[] = "Please enter a valid date of birth.";
        } elseif ($dobDate > $cutoffDate) {
            $errors[] = "You must be at least 18 years old to register.";
        }
    }
    if ($gender === "") $errors[] = "Please select your gender.";
    if ($course === "") $errors[] = "Please select a course.";
    if ($address === "") $errors[] = "Please enter your address.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <main class="page">
        <header class="hero">
            <span class="eyebrow">STUDENT PORTAL</span>
            <h1>Student Registration</h1>
            <p>Fill in your details to complete your online application.</p>
        </header>

        <?php if ($submitted && count($errors) === 0): ?>
            <section class="result-card">
                <div class="success-mark">✓</div>
                <h2>Registration Successful!</h2>
                <p class="result-intro">Your application details have been submitted successfully.</p>
                <div class="details">
                    <div><span>Full Name</span><strong><?= clean($name) ?></strong></div>
                    <div><span>Email Address</span><strong><?= clean($email) ?></strong></div>
                    <div><span>Phone Number</span><strong><?= clean($phone) ?></strong></div>
                    <div><span>Date of Birth</span><strong><?= clean($dob) ?></strong></div>
                    <div><span>Gender</span><strong><?= clean($gender) ?></strong></div>
                    <div><span>Course</span><strong><?= clean($course) ?></strong></div>
                    <div class="full"><span>Address</span><strong><?= nl2br(clean($address)) ?></strong></div>
                </div>
                <button class="primary-btn" onclick="window.print()">Print Application</button>
                <a class="text-link" href="index.php">Submit another application</a>
            </section>
        <?php else: ?>
            <?php if ($submitted && count($errors) > 0): ?>
                <div class="error-box">
                    <strong>Please correct the following:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= clean($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="registrationForm" class="form-card" method="POST" action="index.php">
                <div class="section-heading">
                    <h2>Personal Information</h2>
                    <span>All fields are required</span>
                </div>

                <div class="form-grid">
                    <div class="field full">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" value="<?= clean($name) ?>" required>
                    </div>

                    <div class="field">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="example@email.com" value="<?= clean($email) ?>" required>
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" maxlength="10" value="<?= clean($phone) ?>" required>
                    </div>

                    <div class="field">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" max="<?= clean($maxDob) ?>" value="<?= clean($dob) ?>" required>
                    </div>

                    <div class="field">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="Female" <?= $gender === "Female" ? "selected" : "" ?>>Female</option>
                            <option value="Male" <?= $gender === "Male" ? "selected" : "" ?>>Male</option>
                            <option value="Other" <?= $gender === "Other" ? "selected" : "" ?>>Other</option>
                            <option value="Prefer not to say" <?= $gender === "Prefer not to say" ? "selected" : "" ?>>Prefer not to say</option>
                        </select>
                    </div>

                    <div class="field full">
                        <label for="course">Course Applying For</label>
                        <select id="course" name="course" required>
                            <option value="">Choose your course</option>
                            <option value="Computer Science Engineering" <?= $course === "Computer Science Engineering" ? "selected" : "" ?>>Computer Science Engineering</option>
                            <option value="Information Science Engineering" <?= $course === "Information Science Engineering" ? "selected" : "" ?>>Information Science Engineering</option>
                            <option value="Electronics and Communication Engineering" <?= $course === "Electronics and Communication Engineering" ? "selected" : "" ?>>Electronics and Communication Engineering</option>
                            <option value="Mechanical Engineering" <?= $course === "Mechanical Engineering" ? "selected" : "" ?>>Mechanical Engineering</option>
                            <option value="Civil Engineering" <?= $course === "Civil Engineering" ? "selected" : "" ?>>Civil Engineering</option>
                        </select>
                    </div>

                    <div class="field full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required><?= clean($address) ?></textarea>
                    </div>
                </div>

                <div class="form-footer">
                    <p>By submitting, you confirm that the information provided is correct.</p>
                    <button type="submit" class="primary-btn">Submit Application <span>→</span></button>
                </div>
            </form>
        <?php endif; ?>

        <footer>© 2026 Student Registration Portal</footer>
    </main>
    <script src="script.js"></script>
</body>
</html>
