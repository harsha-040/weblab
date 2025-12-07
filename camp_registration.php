<?php
// 1. Database Connection
$con = mysqli_connect("localhost", "root", "", "fitness_camp");

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 2. Initialize Variables
$submitted = $_SERVER["REQUEST_METHOD"] === "POST";
$errors = [];
$insert_success = false; // Flag to check if DB insert worked

// 3. Collect Data
$data = [
    "full_name"        => $_POST["full_name"]        ?? "",
    "age"              => $_POST["age"]              ?? "",
    "gender"           => $_POST["gender"]           ?? "",
    "college"          => $_POST["college"]          ?? "",
    "course"           => $_POST["course"]           ?? "",
    "year"             => $_POST["year"]             ?? "",
    "email"            => $_POST["email"]            ?? "",
    "phone"            => $_POST["phone"]            ?? "",
    "batch"            => $_POST["batch"]            ?? "",
    "health"           => $_POST["health"]           ?? "",
    "activities"       => $_POST["activities"]       ?? [],
    "terms"            => $_POST["terms"]            ?? ""
];

// 4. Validation
if ($submitted) {
    if (trim($data["full_name"]) === "") $errors[] = "Full Name is required.";
    if (trim($data["age"]) === "" || !is_numeric($data["age"])) $errors[] = "Valid Age is required.";
    if (trim($data["email"]) === "") $errors[] = "Email is required.";
    if (trim($data["phone"]) === "") $errors[] = "Phone number is required.";
    if ($data["terms"] !== "yes") $errors[] = "You must accept the terms and conditions.";

    // 5. Database Insertion (Only if no validation errors)
    if (empty($errors)) {
        
        // Prepare data for DB format
        // Convert array of activities to a comma-separated string
        $activities_str = is_array($data["activities"]) ? implode(", ", $data["activities"]) : "";
        // Convert terms 'yes' to 1, else 0
        $terms_int = ($data["terms"] === "yes") ? 1 : 0;

        $sql = "INSERT INTO registrations (full_name, age, gender, college, course, year, email, phone, batch, health, activities, terms) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($con, $sql)) {
            // Bind parameters: 
            // s = string, i = integer
            // Schema: s, i, s, s, s, s, s, s, s, s, s, i
            mysqli_stmt_bind_param($stmt, "sisssssssssi", 
                $data["full_name"],
                $data["age"],
                $data["gender"],
                $data["college"],
                $data["course"],
                $data["year"],
                $data["email"],
                $data["phone"],
                $data["batch"],
                $data["health"],
                $activities_str,
                $terms_int
            );

            if (mysqli_stmt_execute($stmt)) {
                $insert_success = true;
            } else {
                $errors[] = "Database Error: " . mysqli_error($con);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Query Preparation Error: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fitness &amp; Wellness Camp Registration for Students</title>

    <style>
        body{ font-family: Arial, sans-serif; background:#f2f2f2; margin:0; padding:0; }
        .container{ width: 800px; margin: 20px auto; background:#ffffff; padding:20px 25px; border-radius:8px; box-shadow:0 0 8px rgba(0,0,0,0.1); }
        h1,h2{ text-align:center; margin-top:0; }
        .subtitle{ text-align:center; color:#555; margin-bottom:20px; }
        form label{ display:block; margin-top:10px; font-weight:bold; }
        form input[type="text"], form input[type="number"], form input[type="email"], form textarea, form select{ width:100%; padding:6px; margin-top:4px; box-sizing:border-box; }
        textarea{ resize:vertical; }
        .row{ display:flex; gap:10px; }
        .row > div{ flex:1; }
        .checkbox-group, .radio-group{ margin-top:5px; }
        .checkbox-group label, .radio-group label{ font-weight:normal; display:inline-block; margin-right:10px; }
        .btn{ margin-top:15px; padding:8px 16px; border:none; background:#0077cc; color:white; font-weight:bold; cursor:pointer; border-radius:4px; }
        .btn:hover{ background:#005fa0; }
        .error-box{ border:1px solid #cc0000; background:#ffe5e5; color:#990000; padding:8px 10px; margin-bottom:10px; border-radius:4px; }
        .success-card{ border:1px solid #0077cc; background:#e7f3ff; padding:15px; border-radius:6px; margin-top:15px; }
        .info-table{ width:100%; border-collapse:collapse; margin-top:10px; }
        .info-table th, .info-table td{ border:1px solid #ccc; padding:6px 8px; text-align:left; }
        .info-table th{ width:30%; background:#f7f7f7; }
        .small-note{ font-size:12px; color:#777; }
        .name-count{ font-size:12px; color:#555; }
    </style>
</head>
<body>

<div class="container">
    <h1>Fitness &amp; Wellness Camp Registration</h1>
    <p class="subtitle">Please fill in your details to register for the camp.</p>

    <?php if ($submitted && empty($errors) && $insert_success): ?>
        <div class="success-card result-card">
            <h2>Registration Successful!</h2>
            <p>Data saved to database. Thank you, <strong><?php echo htmlspecialchars($data["full_name"]); ?></strong>.</p>
            <table class="info-table">
                <tr><th>Full Name</th><td><?php echo htmlspecialchars($data["full_name"]); ?></td></tr>
                <tr><th>Age</th><td><?php echo htmlspecialchars($data["age"]); ?></td></tr>
                <tr><th>Gender</th><td><?php echo htmlspecialchars($data["gender"]); ?></td></tr>
                <tr><th>College</th><td><?php echo htmlspecialchars($data["college"]); ?></td></tr>
                <tr><th>Course</th><td><?php echo htmlspecialchars($data["course"]); ?></td></tr>
                <tr><th>Year</th><td><?php echo htmlspecialchars($data["year"]); ?></td></tr>
                <tr><th>Email</th><td><?php echo htmlspecialchars($data["email"]); ?></td></tr>
                <tr><th>Phone</th><td><?php echo htmlspecialchars($data["phone"]); ?></td></tr>
                <tr><th>Preferred Batch</th><td><?php echo htmlspecialchars($data["batch"]); ?></td></tr>
                <tr>
                    <th>Activities</th>
                    <td>
                        <?php 
                        // Display the array from the form data (not the imploded string)
                        echo (!empty($data["activities"])) ? htmlspecialchars(implode(", ", $data["activities"])) : "None"; 
                        ?>
                    </td>
                </tr>
                <tr><th>Health Conditions</th><td><?php echo nl2br(htmlspecialchars($data["health"])); ?></td></tr>
            </table>
            <p style="margin-top:10px;">
                <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">Register another student</a>
            </p>
        </div>

    <?php else: ?>
        <?php if ($submitted && !empty($errors)): ?>
            <div class="error-box">
                <strong>Please correct the following:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="" onsubmit="return validateForm();">

            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($data["full_name"]); ?>">
            <span class="name-count">Characters: <span id="nameCount">0</span></span>

            <div class="row">
                <div>
                    <label for="age">Age:</label>
                    <input type="number" name="age" id="age" value="<?php echo htmlspecialchars($data["age"]); ?>">
                </div>
                <div>
                    <label>Gender:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="gender" value="Male" <?php if ($data["gender"]==="Male") echo "checked"; ?>> Male</label>
                        <label><input type="radio" name="gender" value="Female" <?php if ($data["gender"]==="Female") echo "checked"; ?>> Female</label>
                        <label><input type="radio" name="gender" value="Other" <?php if ($data["gender"]==="Other") echo "checked"; ?>> Other</label>
                    </div>
                </div>
            </div>

            <label for="college">College Name:</label>
            <input type="text" name="college" id="college" value="<?php echo htmlspecialchars($data["college"]); ?>">

            <div class="row">
                <div>
                    <label for="course">Course / Department:</label>
                    <input type="text" name="course" id="course" value="<?php echo htmlspecialchars($data["course"]); ?>">
                </div>
                <div>
                    <label for="year">Year:</label>
                    <select name="year" id="year">
                        <option value="">--Select--</option>
                        <option value="1st Year"  <?php if ($data["year"]==="1st Year")  echo "selected";?>>1st Year</option>
                        <option value="2nd Year"  <?php if ($data["year"]==="2nd Year")  echo "selected";?>>2nd Year</option>
                        <option value="3rd Year"  <?php if ($data["year"]==="3rd Year")  echo "selected";?>>3rd Year</option>
                        <option value="4th Year"  <?php if ($data["year"]==="4th Year")  echo "selected";?>>4th Year</option>
                    </select>
                </div>
            </div>

            <label for="email">Email ID:</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($data["email"]); ?>">

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($data["phone"]); ?>">

            <label for="batch">Preferred Batch Time:</label>
            <select name="batch" id="batch">
                <option value="">--Select--</option>
                <option value="6:00 AM - 7:00 AM"   <?php if ($data["batch"]==="6:00 AM - 7:00 AM")   echo "selected";?>>6:00 AM - 7:00 AM</option>
                <option value="7:00 AM - 8:00 AM"   <?php if ($data["batch"]==="7:00 AM - 8:00 AM")   echo "selected";?>>7:00 AM - 8:00 AM</option>
                <option value="4:00 PM - 5:00 PM"   <?php if ($data["batch"]==="4:00 PM - 5:00 PM")   echo "selected";?>>4:00 PM - 5:00 PM</option>
                <option value="5:00 PM - 6:00 PM"   <?php if ($data["batch"]==="5:00 PM - 6:00 PM")   echo "selected";?>>5:00 PM - 6:00 PM</option>
            </select>

            <label>Activities Interested In:</label>
            <div class="checkbox-group">
                <?php
                $activityOptions = ["Yoga","Zumba","Meditation","Sports Conditioning"];
                foreach ($activityOptions as $act): ?>
                    <label>
                        <input type="checkbox" name="activities[]" value="<?php echo $act; ?>"
                            <?php if (is_array($data["activities"]) && in_array($act, $data["activities"])) echo "checked"; ?>>
                        <?php echo $act; ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <label for="health">Any Health Issues / Medical Conditions:</label>
            <textarea name="health" id="health" rows="3"><?php echo htmlspecialchars($data["health"]); ?></textarea>
            <span class="small-note">If none, you can leave this empty or write "NIL".</span>

            <label>
                <input type="checkbox" name="terms" value="yes" <?php if ($data["terms"]==="yes") echo "checked"; ?>>
                I confirm that the information provided is correct.
            </label>

            <button type="submit" class="btn">Submit Registration</button>
        </form>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function validateForm(){
    var name  = document.getElementById("full_name").value.trim();
    var age   = document.getElementById("age").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var terms = document.querySelector("input[name='terms']:checked");

    if(name === ""){ alert("Please enter your full name."); return false; }
    if(age === "" || isNaN(age)){ alert("Please enter a valid age."); return false; }
    if(email === ""){ alert("Please enter your email."); return false; }
    if(phone === ""){ alert("Please enter your phone number."); return false; }
    if(!terms){ alert("Please accept the terms and conditions."); return false; }
    return true;
}

$(document).ready(function(){
    $("#full_name").on("input", function(){ $("#nameCount").text($(this).val().length); }).trigger("input");
    $(".result-card").hide().fadeIn(600);
});
</script>

</body>
</html>