
<?php
$submitted = false;
$error = "";
$data = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = [
        "fullname", "email", "phone", "dob", "gender",
        "address", "college", "department", "course",
        "year", "semester", "skills"
    ];

    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
        if ($data[$field] === "") {
            $error = "Please complete all required fields.";
        }
    }

    if (!$error && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }

    if (!$error && !preg_match("/^[0-9]{10}$/", $data["phone"])) {
        $error = "Enter a valid 10-digit phone number.";
    }

    if (!$error && strtotime($data["dob"]) > time()) {
        $error = "Date of birth cannot be in the future.";
    }

    if (!$error) {
        $submitted = true;
    }
}

function h($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusConnect | Student Enrollment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">C.</div>
            <div>
                <h2>campus<span>connect</span></h2>
                <small>STUDENT PORTAL</small>
            </div>
        </div>

        <div class="side-intro">
            <span class="eyebrow">YOUR NEXT CHAPTER</span>
            <h1>Every great journey starts with a <em>first step.</em></h1>
            <p>Complete your student profile and take the first step towards your academic future.</p>
        </div>

        <div class="steps">
            <div class="step active">
                <span>01</span>
                <div>
                    <strong>Personal profile</strong>
                    <small>Who you are</small>
                </div>
            </div>
            <div class="step">
                <span>02</span>
                <div>
                    <strong>Academic details</strong>
                    <small>What you study</small>
                </div>
            </div>
            <div class="step">
                <span>03</span>
                <div>
                    <strong>Final details</strong>
                    <small>Your skills</small>
                </div>
            </div>
        </div>

        <div class="sidebar-bottom">
            <span class="live-dot"></span> REGISTRATION OPEN
            <p>Designed for tomorrow's achievers.</p>
        </div>
    </aside>

    <main class="content">

        <?php if ($submitted): ?>

            <section class="result-card">
                <div class="success-mark">✓</div>
                <span class="eyebrow">APPLICATION RECEIVED</span>
                <h1>You're officially <em>on your way!</em></h1>
                <p class="result-sub">Your student registration details have been submitted successfully.</p>

                <div class="details">
                    <h2>Student profile</h2>

                    <?php
                    $labels = [
                        "fullname" => "Full name",
                        "email" => "Email address",
                        "phone" => "Phone number",
                        "dob" => "Date of birth",
                        "gender" => "Gender",
                        "address" => "Address",
                        "college" => "College",
                        "department" => "Department",
                        "course" => "Course",
                        "year" => "Year of study",
                        "semester" => "Semester",
                        "skills" => "Technical skills"
                    ];
                    foreach ($labels as $key => $label):
                    ?>
                    <div class="detail">
                        <span><?= h($label) ?></span>
                        <strong><?= h($data[$key]) ?></strong>
                    </div>
                    <?php endforeach; ?>
                </div>

                <button class="primary-btn no-print" onclick="window.print()">
                    Print application ↗
                </button>
                <a href="index.php" class="secondary-btn no-print">Register another student</a>
            </section>

        <?php else: ?>

            <header class="topbar">
                <div>
                    <span class="eyebrow">STUDENT ENROLLMENT / 2026</span>
                    <h2>New student registration</h2>
                </div>
                <div class="top-tag">APPLICATION FORM <span>✦</span></div>
            </header>

            <div class="welcome">
                <div>
                    <span class="eyebrow">WELCOME ABOARD</span>
                    <h1>Let's get to <em>know you.</em></h1>
                    <p>Share your details below to create your student profile.</p>
                </div>
                <div class="welcome-art">✳</div>
            </div>

            <?php if ($error): ?>
                <div class="error"><?= h($error) ?></div>
            <?php endif; ?>

            <form method="POST" id="registrationForm">

                <section class="form-section">
                    <div class="section-heading">
                        <span class="number">01</span>
                        <div>
                            <h3>Personal information</h3>
                            <p>Let's start with the basics.</p>
                        </div>
                    </div>

                    <div class="field full">
                        <label>Full name <b>*</b></label>
                        <input type="text" name="fullname" placeholder="e.g. Ananya Sharma" required>
                    </div>

                    <div class="grid">
                        <div class="field">
                            <label>Email address <b>*</b></label>
                            <input type="email" name="email" placeholder="you@example.com" required>
                        </div>
                        <div class="field">
                            <label>Mobile number <b>*</b></label>
                            <input type="tel" name="phone" placeholder="10-digit number" maxlength="10" pattern="[0-9]{10}" required>
                        </div>
                        <div class="field">
                            <label>Date of birth <b>*</b></label>
                            <input type="date" name="dob" max="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="field">
                            <label>Gender <b>*</b></label>
                            <select name="gender" required>
                                <option value="">Choose an option</option>
                                <option>Female</option>
                                <option>Male</option>
                                <option>Other</option>
                                <option>Prefer not to say</option>
                            </select>
                        </div>
                    </div>

                    <div class="field full">
                        <label>Residential address <b>*</b></label>
                        <textarea name="address" placeholder="Enter your complete address" required></textarea>
                    </div>
                </section>

                <section class="form-section">
                    <div class="section-heading">
                        <span class="number">02</span>
                        <div>
                            <h3>Academic information</h3>
                            <p>Tell us about your education.</p>
                        </div>
                    </div>

                    <div class="field full">
                        <label>College / Institution name <b>*</b></label>
                        <input type="text" name="college" placeholder="Enter institution name" required>
                    </div>

                    <div class="grid">
                        <div class="field">
                            <label>Department <b>*</b></label>
                            <select name="department" required>
                                <option value="">Select department</option>
                                <option>Computer Science and Engineering</option>
                                <option>Information Science</option>
                                <option>Electronics and Communication</option>
                                <option>Mechanical Engineering</option>
                                <option>Civil Engineering</option>
                                <option>Electrical Engineering</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Course <b>*</b></label>
                            <select name="course" required>
                                <option value="">Select course</option>
                                <option>BE</option>
                                <option>BTech</option>
                                <option>BCA</option>
                                <option>BSc</option>
                                <option>BCom</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Year of study <b>*</b></label>
                            <select name="year" required>
                                <option value="">Select year</option>
                                <option>1st Year</option>
                                <option>2nd Year</option>
                                <option>3rd Year</option>
                                <option>4th Year</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Current semester <b>*</b></label>
                            <select name="semester" required>
                                <option value="">Select semester</option>
                                <option>1st Semester</option>
                                <option>2nd Semester</option>
                                <option>3rd Semester</option>
                                <option>4th Semester</option>
                                <option>5th Semester</option>
                                <option>6th Semester</option>
                                <option>7th Semester</option>
                                <option>8th Semester</option>
                            </select>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <div class="section-heading">
                        <span class="number">03</span>
                        <div>
                            <h3>Your skill set</h3>
                            <p>What are you good at?</p>
                        </div>
                    </div>

                    <div class="field full">
                        <label>Technical skills <b>*</b></label>
                        <textarea name="skills" placeholder="e.g. Python, HTML, CSS, JavaScript..." required></textarea>
                    </div>
                </section>

                <div class="form-footer">
                    <p><span>✦</span> Check your details before submitting.</p>
                    <button type="submit" class="primary-btn">Submit application <span>↗</span></button>
                </div>

            </form>

            <footer>© 2026 CampusConnect · Student Enrollment Portal</footer>

        <?php endif; ?>

    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
