<?php
require_once 'db_connect.php';

// Logout (optional)
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_start();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Fetch all contact messages
$sql = "SELECT id, name, email, message, created_at FROM contacts ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inbox / Contact Messages</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
    padding:30px;
}

.container{
    width:95%;
    max-width:1200px;
    margin:auto;
    background:#fff;
    border-radius:10px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.header-area{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header-area h1{
    color:#333;
}

.logout-btn{
    background:#dc3545;
    color:#fff;
    text-decoration:none;
    padding:10px 18px;
    border-radius:5px;
    font-weight:bold;
}

.logout-btn:hover{
    background:#bb2d3b;
}

.stats{
    margin-bottom:20px;
    font-size:18px;
    font-weight:bold;
    color:#444;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#007bff;
    color:white;
    padding:14px;
}

table td{
    padding:12px;
    border:1px solid #ddd;
    vertical-align:top;
}

table tr:nth-child(even){
    background:#f8f8f8;
}

.email-link{
    color:#007bff;
    text-decoration:none;
}

.email-link:hover{
    text-decoration:underline;
}

.date-time{
    font-size:13px;
    color:#555;
}

.no-data{
    text-align:center;
    color:red;
    font-weight:bold;
    padding:30px;
}
</style>

</head>
<body>

<div class="container">

<div class="header-area">
<h1>Inbox / Submissions</h1>

<a href="view_contacts.php?action=logout" class="logout-btn">
Logout
</a>

</div>

<div class="stats">
Total Messages :
<?php echo $result->num_rows; ?>
</div>

<div style="overflow-x:auto;">

<table>

<thead>

<tr>

<th>Name</th>

<th>Email</th>

<th>Message</th>

<th>Date & Time</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td>
<strong><?php echo htmlspecialchars($row['name']); ?></strong>
</td>

<td>
<a class="email-link" href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
<?php echo htmlspecialchars($row['email']); ?>
</a>
</td>

<td>
<?php echo nl2br(htmlspecialchars($row['message'])); ?>
</td>

<td class="date-time">
<?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?>
</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4" class="no-data">

No messages received yet.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</body>
</html>
