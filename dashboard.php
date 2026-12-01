<?php
session_start();
include "db_connect.php";

$search = mysqli_real_escape_string($conn, $_GET['search'] ?? "");
$course = mysqli_real_escape_string($conn, $_GET['course'] ?? "");
$state = mysqli_real_escape_string($conn, $_GET['state'] ?? "");
$income = mysqli_real_escape_string($conn, $_GET['income_limit'] ?? "");
$category = mysqli_real_escape_string($conn, $_GET['category'] ?? "");
$percentage = mysqli_real_escape_string($conn, $_GET['percentage'] ?? "");

$query = "SELECT * FROM scholarships WHERE 1=1";

if($search != ""){
    $query .= " AND (scholarship_name LIKE '%$search%' OR description LIKE '%$search%')";
}

if($course != ""){
    $query .= " AND (course='$course' OR course='Any UG Course')";
}

if($state != ""){
    $query .= " AND (state='$state' OR state='All India')";
}

if($income != ""){
    $query .= " AND income_limit='$income'";
}

if($category != ""){
    $query .= " AND category='$category'";
}

if($percentage != ""){
    $query .= " AND percentage='$percentage'";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Scholarship Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">
<h1>🎓 Smart Scholarship Finder</h1>

<?php if(isset($_SESSION['fullname'])): ?>
<p><b>Welcome, <?php echo $_SESSION['fullname']; ?>!</b></p>
<?php endif; ?>

<form method="GET" action="dashboard.php">

<input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search Scholarships">

<select name="course">
<option value="">Select Course</option>
<option value="B.Sc Software Systems" <?php if($course=="B.Sc Software Systems") echo "selected"; ?>>B.Sc Software Systems</option>
<option value="B.Sc Computer Science" <?php if($course=="B.Sc Computer Science") echo "selected"; ?>>B.Sc Computer Science</option>
<option value="BCA" <?php if($course=="BCA") echo "selected"; ?>>BCA</option>
<option value="B.Tech" <?php if($course=="B.Tech") echo "selected"; ?>>B.Tech</option>
<option value="Any UG Course" <?php if($course=="Any UG Course") echo "selected"; ?>>Any UG Course</option>
</select>

<select name="state">
<option value="">Select State</option>
<option value="Tamil Nadu" <?php if($state=="Tamil Nadu") echo "selected"; ?>>Tamil Nadu</option>
<option value="Kerala" <?php if($state=="Kerala") echo "selected"; ?>>Kerala</option>
<option value="Karnataka" <?php if($state=="Karnataka") echo "selected"; ?>>Karnataka</option>
<option value="Andhra Pradesh" <?php if($state=="Andhra Pradesh") echo "selected"; ?>>Andhra Pradesh</option>
<option value="Maharashtra" <?php if($state=="Maharashtra") echo "selected"; ?>>Maharashtra</option>
<option value="All India" <?php if($state=="All India") echo "selected"; ?>>All India</option>
</select>

<select name="income_limit">
<option value="">Select Family Income</option>
<option value="Below 100000" <?php if($income=="Below 100000") echo "selected"; ?>>Below ₹1,00,000</option>
<option value="100000-250000" <?php if($income=="100000-250000") echo "selected"; ?>>₹1,00,000 - ₹2,50,000</option>
<option value="250000-500000" <?php if($income=="250000-500000") echo "selected"; ?>>₹2,50,000 - ₹5,00,000</option>
<option value="Above 500000" <?php if($income=="Above 500000") echo "selected"; ?>>Above ₹5,00,000</option>
</select>

<select name="category">
<option value="">Select Category</option>
<option value="General" <?php if($category=="General") echo "selected"; ?>>General</option>
<option value="OBC" <?php if($category=="OBC") echo "selected"; ?>>OBC</option>
<option value="SC" <?php if($category=="SC") echo "selected"; ?>>SC</option>
<option value="ST" <?php if($category=="ST") echo "selected"; ?>>ST</option>
</select>

<select name="percentage">
<option value="">Select Percentage</option>
<option value="Above 90%" <?php if($percentage=="Above 90%") echo "selected"; ?>>Above 90%</option>
<option value="75% - 90%" <?php if($percentage=="75% - 90%") echo "selected"; ?>>75% - 90%</option>
<option value="60% - 75%" <?php if($percentage=="60% - 75%") echo "selected"; ?>>60% - 75%</option>
<option value="Below 60%" <?php if($percentage=="Below 60%") echo "selected"; ?>>Below 60%</option>
</select>

<button type="submit">Find Scholarship</button>
<a href="dashboard.php"><button type="button">Reset</button></a>

</form>

<hr>

<h2>Recommended Scholarships</h2>

<?php
if($result && mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<div class='scholarship-card'>";
        echo "<h3>".htmlspecialchars($row['scholarship_name'])."</h3>";
        echo "<p><b>Course:</b> ".htmlspecialchars($row['course'])."</p>";
        echo "<p><b>State:</b> ".htmlspecialchars($row['state'])."</p>";
        echo "<p><b>Income:</b> ".htmlspecialchars($row['income_limit'])."</p>";
        echo "<p><b>Last Date:</b> ".htmlspecialchars($row['last_date'])."</p>";
        echo "<p>".htmlspecialchars($row['description'])."</p>";
        echo "<a href='".htmlspecialchars($row['apply_link'])."' target='_blank'><button type='button'>Apply Now</button></a>";
        echo "</div>";
    }
}else{
    echo "<h3>No scholarships found matching your filters.</h3>";
}
?>

</div>

</body>
</html>
