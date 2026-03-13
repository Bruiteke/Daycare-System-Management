<?php
session_start();
include 'connection.php';

$today = date('Y-m-d');
$currentTime = date('H:i:s');

/* =========================
   HANDLE CHECK IN
========================= */
if (isset($_POST['check_in'])) {
    $child_id = $_POST['child_id'];

    $check = mysqli_query($conn, "
        SELECT * FROM attendance 
        WHERE child_id='$child_id' 
        AND date='$today'
    ");

    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "
            INSERT INTO attendance (child_id, status, date, time)
            VALUES ('$child_id', 'checked_in', '$today', '$currentTime')
        ");
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* =========================
   HANDLE CHECK OUT
========================= */
if (isset($_POST['check_out'])) {
    $child_id = $_POST['child_id'];

    mysqli_query($conn, "
        UPDATE attendance 
        SET status='checked_out', time='$currentTime'
        WHERE child_id='$child_id' AND date='$today'
    ");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* Checked In Today */
$checkedInQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM attendance 
    WHERE status='checked_in' AND date='$today'
");
$checkedIn = mysqli_fetch_assoc($checkedInQuery)['total'] ?? 0;

/* Checked Out Today */
$checkedOutQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM attendance 
    WHERE status='checked_out' AND date='$today'
");
$checkedOut = mysqli_fetch_assoc($checkedOutQuery)['total'] ?? 0;

/* Total Enrolled Children */
$totalChildrenQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM enrollment 
    WHERE status='approved'
");
$totalChildren = mysqli_fetch_assoc($totalChildrenQuery)['total'] ?? 0;

/* Present = Checked In Today */
$presentQuery = mysqli_query($conn,"
    SELECT COUNT(DISTINCT child_id) AS total
    FROM attendance
    WHERE date='$today'
");

$present = mysqli_fetch_assoc($presentQuery)['total'] ?? 0;

/* Absent = Approved - Present */
$absent = max(0, $totalChildren - $present);

/* FETCH ENROLLED CHILDREN */
$childrenQuery = "
    SELECT 
        e.id AS enrollment_id,
        e.status,
        c.id AS child_id,
        c.child_name,
        c.age,
        c.gender,
        c.emergency_contact_name,
        c.emergency_contact_phone
    FROM enrollment e
    JOIN children c ON e.child_id = c.id
    ORDER BY e.id DESC
";

$childrenResult = mysqli_query($conn, $childrenQuery);

// where bus capacity is edited
if (!isset($_SESSION['buses'])) {
    $_SESSION['buses'] = [
        1 => ['capacity' => 20, 'assigned' => 12, 'status' => 'Active'],
        2 => ['capacity' => 18, 'assigned' => 18, 'status' => 'Active'],
        3 => ['capacity' => 15, 'assigned' => 7,  'status' => 'Inactive'],
    ];
}

if (!isset($_SESSION['remarks'])) {
    $_SESSION['remarks'] = [];
}

// Toggle bus status 
if (isset($_POST['bus_id'])) {
    $busId = (int) $_POST['bus_id'];
    if (isset($_SESSION['buses'][$busId])) {
        $_SESSION['buses'][$busId]['status'] =
            $_SESSION['buses'][$busId]['status'] === 'Active'
            ? 'Inactive'
            : 'Active';
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// child remarks saving
if (isset($_POST['child_id']) && isset($_POST['text'])) {
    $_SESSION['remarks'][(int)$_POST['child_id']] = $_POST['text'];
    echo json_encode(['success' => true]);
    exit;
}

$buses = $_SESSION['buses'];
$remarks = $_SESSION['remarks'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daycare Admin Dashboard</title>
<link rel="stylesheet" href="admin.css?v=BUS1">
<style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
  }

body {
background: #f9fafc;
color: #333;
}

.navbar {
background: #ffb700;
display: flex;
justify-content: space-between;
align-items: center;
padding: 1rem 2rem;
color: #fff;
font-weight: bold;
box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.logo {
font-size: 1.3rem;
}

.nav-actions {
display: flex;
align-items: center;
gap: 1rem;
}

.search {
padding: 0.4rem 0.8rem;
border-radius: 6px;
border: none;
outline: none;
width: 180px;
}

.icon-btn {
background: transparent;
border: none;
cursor: pointer;
font-size: 1.2rem;
}

.profile {
display: flex;
align-items: center;
gap: 0.5rem;
}

.profile img {
width: 35px;
height: 35px;
border-radius: 50%;
}

.dashboard {
padding: 2rem;
}

.stats-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
gap: 1.2rem;
margin-bottom: 2rem;
}

.card {
border-radius: 16px;
padding: 1.5rem;
text-align: center;
color: #fff;
font-weight: bold;
box-shadow: 0 4px 10px rgba(0,0,0,0.1);
transition: transform 0.2s ease-in-out;
}

.card:hover {
transform: translateY(-5px);
}

.card h3 {
font-size: 1.1rem;
margin-bottom: 0.5rem;
}

.card .count {
font-size: 2rem;
}

.orange { background: #ff9100; }
.yellow { background: #ffd600; color: #444; }
.green { background: #2ecc71; }
.red { background: #e74c3c; }

.table-section {
background: #fff;
border-radius: 16px;
padding: 1.5rem;
box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.table-section h2 {
margin-bottom: 1rem;
color: #333;
}

table {
width: 100%;
border-collapse: collapse;
}

th, td {
text-align: left;
padding: 0.8rem;
border-bottom: 1px solid #f1f1f1;
}

tbody tr:hover {
background: #fff6e6;
}

.status {
padding: 0.3rem 0.6rem;
border-radius: 8px;
font-size: 0.85rem;
font-weight: 500;
}

.checkedin { background: #2ecc71; color: #fff; }
.checkedout { background: #ffb700; color: #fff; }
.absent { background: #e74c3c; color: #fff; }

@media (max-width: 768px) {
.navbar {
flex-direction: column;
gap: 0.8rem;
}

.search {
    width: 100%;
}


}

.bus-section {
    margin-top: 40px;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.bus-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px; 
}

.bus-table thead th {
    text-align: left;
    padding: 12px 16px;
    font-size: 14px;
    color: #555;
    background: #f5f7fa;
}

.bus-table tbody tr {
    background: #fafafa;
    border-radius: 10px;
}

.bus-table td {
    padding: 14px 16px;
    vertical-align: middle;
}

.bus-status {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
}

.bus-status.active {
    background: #4caf50;
    color: white;
}

.bus-status.inactive {
    background: #f44336;
    color: white;
}

.toggle-btn {
    padding: 8px 16px;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: bold;
    transition: background 0.2s ease;
    background: #2196f3;
    color: white;
}

.toggle-btn:hover {
    background: #1976d2;
}

.bus-table td:last-child {
    text-align: center;
}

.toggle-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    background: #2196f3;
    color: white;
    font-size: 13px;
}

.toggle-btn:hover {
    background: #1976d2;
}
.bus-status.inactive {
    opacity: 0.85;
}
.admin-area {
    display: flex;
    align-items: center;
    gap: 15px;
    font-weight: 600;
}

.admin-name {
    color: #333;
}

.logout-btn {
    text-decoration: none;
    padding: 6px 12px;
    background: #ff4d4d;
    color: white;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s ease;
}

.logout-btn:hover {
    background: #e60000;
}


.modal {
    display: none;
    position: fixed !important;
    z-index: 9999 !important;
    inset: 0;
    background: rgba(0,0,0,0.5);
}

.modal-content {
    background: #fff;
    padding: 20px;
    width: 320px;
    border-radius: 8px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.child-name {
    cursor: pointer;
    color: #007bff;
    font-weight: 600;
}

.child-name:hover {
    text-decoration: underline;
}

.close-modal {
    float: right;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
}
 </style>
</head>

<body>

<header class="navbar">
    <div class="logo">🌞 Davido Daycare</div>
    <div class="nav-actions">
    
    <div class="admin-area">
        <span class="admin-name">
            <?= $_SESSION['admin_name'] ?? 'Admin'; ?>
        </span>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>
    </div>
</div>
</header>

<main class="dashboard">

<section class="stats-grid">
    <div class="card orange">
        <h3>Checked In</h3>
        <p class="count"><?= $checkedIn ?></p>
    </div>
    <div class="card yellow">
        <h3>Checked Out</h3>
        <p class="count"><?= $checkedOut ?></p>
    </div>
    <div class="card green">
        <h3>Present</h3>
        <p class="count"><?= $present ?></p>
    </div>
    <div class="card red">
        <h3>Absent</h3>
        <p class="count"><?= $absent ?></p>
    </div>
</section>

<section class="bus-section">
<h2>🚌 Bus Management</h2>
<table class="bus-table">
<thead>
<tr>
<th>Bus #</th>
<th>Capacity</th>
<th>Assigned Children</th>
<th>Available Seats</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php foreach ($buses as $id => $bus): ?>
<tr>
<td>Bus <?= $id; ?></td>
<td><?= $bus['capacity']; ?></td>
<td><?= $bus['assigned']; ?></td>
<td><?= $bus['capacity'] - $bus['assigned']; ?></td>
<td>
<span class="bus-status <?= strtolower($bus['status']); ?>">
<?= $bus['status']; ?>
</span>
</td>
<td>
<form method="post" style="margin:0;">
<input type="hidden" name="bus_id" value="<?= $id; ?>">
<button class="toggle-btn">
<?= $bus['status'] === 'Active' ? 'Deactivate' : 'Activate'; ?>
</button>
</form>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</section>

<section class="table-section">
<h2>Children Attendance Overview</h2>
<table>
<thead>
<tr>
<th>Child</th>
<th>Status</th>
<th>Pickup</th>
<th>Remarks</th>
</tr>
</thead>
<tbody>

<?php if(mysqli_num_rows($childrenResult) > 0): ?>
<?php while($child = mysqli_fetch_assoc($childrenResult)): ?>
<tr>

<td>
<img src="child.png" width="40" style="border-radius:50%;">
<span 
    class="child-name"
    data-name="<?= htmlspecialchars($child['child_name']) ?>"
    data-contact="<?= htmlspecialchars($child['emergency_contact_name']) ?>"
    data-phone="<?= htmlspecialchars($child['emergency_contact_phone']) ?>"
>
    <?= htmlspecialchars($child['child_name']) ?>
</span>
<br>
<small>
Age: <?= $child['age'] ?> |
Gender: <?= $child['gender'] ?>
</small>
</td>

<td>
<?php
$attendanceCheck = mysqli_query($conn,"
SELECT status FROM attendance
WHERE child_id='{$child['child_id']}'
AND date='$today'
");

if (mysqli_num_rows($attendanceCheck) == 0) {
?>
<form method="POST" style="display:inline;">
<input type="hidden" name="child_id" value="<?= $child['child_id'] ?>">
<button type="submit" name="check_in" class="status present">
Check In
</button>
</form>
<?php
} else {
$att = mysqli_fetch_assoc($attendanceCheck);
if ($att['status'] == 'checked_in') {
?>
<form method="POST" style="display:inline;">
<input type="hidden" name="child_id" value="<?= $child['child_id'] ?>">
<button type="submit" name="check_out" class="status absent">
Check Out
</button>
</form>
<?php
} else {
?>
<span class="status approved">Completed</span>
<?php
}
}
?>
</td>

<td>
Bus #<?= rand(1,3) ?>
</td>

<td>
<textarea 
class="remark-input"
data-child="<?= $child['child_id'] ?>" 
rows="1" 
placeholder="Add remark..."><?= htmlspecialchars($remarks[$child['child_id']] ?? '') ?></textarea>
</td>

</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="4">No enrolled children found.</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</section>

<section class="table-section">
<h2>Attendance History (Today)</h2>
<table>
<thead>
<tr>
<th>Child</th>
<th>Status</th>
<th>Time</th>
</tr>
</thead>
<tbody>

<?php
$history = mysqli_query($conn,"
SELECT attendance.*, children.child_name
FROM attendance
JOIN children ON attendance.child_id = children.id
WHERE attendance.date='$today'
ORDER BY attendance.time DESC
");

while($row = mysqli_fetch_assoc($history)):
?>
<tr>
<td><?= htmlspecialchars($row['child_name']) ?></td>
<td><?= ucfirst(str_replace('_',' ',$row['status'])) ?></td>
<td><?= $row['time'] ?></td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</section>

</main>

<script>
document.querySelectorAll('.remark-input').forEach(textarea => {
textarea.addEventListener('input', () => {
const childId = textarea.dataset.child;
const text = textarea.value;

fetch('', {
method: 'POST',
headers: {
'Content-Type': 'application/x-www-form-urlencoded'
},
body: new URLSearchParams({
child_id: childId,
text: text
})
})
.then(response => response.json())
.then(data => {
if (!data.success) console.error('Failed to save remark');
})
.catch(err => console.error(err));
});
});
</script>
<div id="contactModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h3 id="modalChildName"></h3>
        <p><strong>Emergency Contact:</strong> <span id="modalContact"></span></p>
        <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
    </div>
</div>

<script>
document.querySelectorAll('.child-name').forEach(name => {
    name.addEventListener('click', () => {

        document.getElementById('modalChildName').innerText = 
            name.dataset.name;

        document.getElementById('modalContact').innerText = 
            name.dataset.contact || 'Not Provided';

        document.getElementById('modalPhone').innerText = 
            name.dataset.phone || 'Not Provided';

        document.getElementById('contactModal').style.display = 'block';
    });
});

document.querySelector('.close-modal').addEventListener('click', () => {
    document.getElementById('contactModal').style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target.id === 'contactModal') {
        document.getElementById('contactModal').style.display = 'none';
    }
});
</script>

</body>
</html>