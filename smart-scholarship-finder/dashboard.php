<?php
include "db_connect.php";

$search = $_GET['search'] ?? "";
$course = $_GET['course'] ?? "";
$state = $_GET['state'] ?? "";
$income = $_GET['income_limit'] ?? "";
$category = $_GET['category'] ?? "";
$percentage = $_GET['percentage'] ?? "";

$query = "SELECT * FROM scholarships WHERE 1=1";

if($search != ""){
    $query .= " AND (scholarship_name LIKE '%$search%' OR description LIKE '%$search%')";
}

if($course != ""){
    $query .= " AND course='$course'";
}

if($state != ""){
    $query .= " AND state='$state'";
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scholarship Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard-container">

<h1>🎓 Smart Scholarship Finder</h1>

<h2>Scholarship Dashboard</h2>

<p>Welcome! Find scholarships that match your profile.</p>

<form method="GET" action="dashboard.php">

<input type="text"
name="search"
value="<?php echo $search; ?>"
placeholder="🔍 Search Scholarships">

<br><br>

<select name="course">

<option value="">Select Course</option>

<option value="B.Sc Software Systems">B.Sc Software Systems</option>

<option value="B.Sc Computer Science">B.Sc Computer Science</option>

<option value="BCA">BCA</option>

<option value="B.Tech">B.Tech</option>

<option value="Any UG Course">Any UG Course</option>

</select>

<select name="state">

<option value="">Select State</option>

<option value="Tamil Nadu">Tamil Nadu</option>

<option value="Kerala">Kerala</option>

<option value="Karnataka">Karnataka</option>

<option value="Andhra Pradesh">Andhra Pradesh</option>

<option value="Maharashtra">Maharashtra</option>

<option value="All India">All India</option>

</select>
<select name="income_limit">

<option value="">Select Family Income</option>

<option value="Below 100000">Below ₹1,00,000</option>

<option value="100000-250000">₹1,00,000 - ₹2,50,000</option>

<option value="250000-500000">₹2,50,000 - ₹5,00,000</option>

<option value="Above 500000">Above ₹5,00,000</option>

</select>

<select name="category">

<option value="">Select Category</option>

<option value="General">General</option>

<option value="OBC">OBC</option>

<option value="SC">SC</option>

<option value="ST">ST</option>

</select>

<select name="percentage">

<option value="">Select Percentage</option>

<option value="Above 90%">Above 90%</option>

<option value="75% - 90%">75% - 90%</option>

<option value="60% - 75%">60% - 75%</option>

<option value="Below 60%">Below 60%</option>

</select>

<br><br>

<button type="submit">Find Scholarships</button>

</form>

<hr>

<h2>⭐ Recommended Scholarships</h2>

<?php
if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){
?>

<div class="scholarship-card">

<h3><?php echo $row['scholarship_name']; ?></h3>

<p><b>Course:</b> <?php echo $row['course']; ?></p>

<p><b>State:</b> <?php echo $row['state']; ?></p>

<p><b>Income:</b> <?php echo $row['income_limit']; ?></p>

<p><b>Last Date:</b> <?php echo $row['last_date']; ?></p>

<p><?php echo $row['description']; ?></p>

<a href="<?php echo $row['apply_link']; ?>" target="_blank">
<button type="button">Apply Now</button>
</a>

</div>

<?php
}
}else{
echo "<h3>No Scholarship Found</h3>";
}
?>
<h2>🏛️ Government Scholarships</h2>

<div class="scholarship-card">
    <h3>National Scholarship Portal</h3>
    <p>Government financial support for students.</p>

    <a href="government.html">
        <button type="button">View Details</button>
    </a>
</div>

<h2>🏢 Private Scholarships</h2>

<div class="scholarship-card">
    <h3>Tata Scholarship</h3>
    <p>Education support provided by private organization.</p>

    <a href="private.html">
        <button type="button">View Details</button>
    </a>
</div>

<h2>🆕 Recently Added Scholarships</h2>

<div class="scholarship-card">
    <h3>New Merit Scholarship</h3>
    <p>Recently added scholarship opportunity.</p>

    <a href="details.html">
        <button type="button">View Details</button>
    </a>
</div>

<h2>⏰ Closing Soon Scholarships</h2>

<div class="scholarship-card">
    <h3>Merit Scholarship</h3>
    <p>Last Date: 30 July 2026</p>

    <button type="button">Apply Now</button>
</div>
<h2>🏛️ Government Scholarships</h2>

<div class="scholarship-card">
    <h3>National Scholarship Portal</h3>
    <p>Government financial support for students.</p>

    <a href="government.html">
        <button type="button">View Details</button>
    </a>
</div>

<h2>🏢 Private Scholarships</h2>

<div class="scholarship-card">
    <h3>Tata Scholarship</h3>
    <p>Education support provided by private organization.</p>

    <a href="private.html">
        <button type="button">View Details</button>
    </a>
</div>

<h2>🆕 Recently Added Scholarships</h2>

<div class="scholarship-card">
    <h3>New Merit Scholarship</h3>
    <p>Recently added scholarship opportunity.</p>

    <a href="details.html">
        <button type="button">View Details</button>
    </a>
</div>

<h2>⏰ Closing Soon Scholarships</h2>

<div class="scholarship-card">
    <h3>Merit Scholarship</h3>
    <p>Last Date: 30 July 2026</p>

    <button type="button">Apply Now</button>
</div>