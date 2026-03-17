<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

/* AUTH CHECK */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-register.php");
    exit;
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "registration");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* DELETE LOGIC */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: registeredstudents.php");
    exit;
}

/* FETCH USERS */
$result = $conn->query("SELECT * FROM users");
$total  = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registered Students</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="../styles/database.css" rel="stylesheet">
</head>
<body>

<!-- ═══ TOPBAR ═══ -->
<nav class="topbar">
    <div class="topbar-brand">
        <div class="dot"></div>
        Admin Portal
    </div>
    <div class="topbar-right">
        <a href="register.php" class="topbar-btn">
            <i class="fa-solid fa-user-plus"></i> Add Student
        </a>
        <a href="logout.php" class="topbar-btn danger">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</nav>

<!-- ═══ PAGE ═══ -->
<div class="page">

    <!-- Page header -->
    <div class="page-header">
        <div class="page-title">
            <h1>Registered Students</h1>
            <p>Manage and export your student registry</p>
            <div class="stat-pill">
                <i class="fa-solid fa-users"></i>
                <?= $total ?> student<?= $total !== 1 ? 's' : '' ?> enrolled
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
        <!-- Search -->
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchBox" placeholder="Search by name, email, phone…">
        </div>

        <!-- Export dropdown (click-based) -->
        <div class="export-wrap">
            <button class="export-toggle" id="exportToggle">
                <i class="fa-solid fa-arrow-up-from-bracket"></i>
                Export
                <i class="fa-solid fa-chevron-down caret"></i>
            </button>

            <div class="export-panel" id="exportPanel">
                <div class="export-panel-header">Choose format</div>

                <a class="export-option" onclick="savePDF(); closeExport();">
                    <div class="opt-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                    <div class="opt-text">
                        <strong>Save as PDF</strong>
                        <small>Printable student report</small>
                    </div>
                </a>

                <a class="export-option" onclick="saveExcel(); closeExport();">
                    <div class="opt-icon excel"><i class="fa-solid fa-file-excel"></i></div>
                    <div class="opt-text">
                        <strong>Save as Excel</strong>
                        <small>Spreadsheet (.xlsx)</small>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <?php if ($total === 0): ?>
        <div class="empty-state">
            <i class="fa-solid fa-user-slash"></i>
            <p>No students registered yet.</p>
        </div>
        <?php else: ?>
        <table id="dataTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()):
                    $fullName = ucfirst($row['firstname']) . ' ' . ucfirst($row['lastname']);
                ?>
                <tr class="search-row">
                    <td><span class="id-chip"><?= $row['id'] ?></span></td>
                    <td>
                        <div class="name-cell">
                            <span class="name-full"><?= htmlspecialchars($fullName) ?></span>
                        </div>
                    </td>
                    <td><span class="email-cell"><?= htmlspecialchars($row['email']) ?></span></td>
                    <td><span class="phone-cell"><?= htmlspecialchars($row['phone']) ?></span></td>
                    <td>
                        <form method="POST"
                              onsubmit="return confirm('Delete <?= htmlspecialchars($fullName, ENT_QUOTES) ?>? This cannot be undone.')">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="delete-btn">
                                <i class="fa-solid fa-trash-can"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>

                <!-- No-results row -->
                <tr id="no-results">
                    <td colspan="5" style="text-align:center;padding:40px;color:#8c959f;">
                        <i class="fa-solid fa-magnifying-glass" style="margin-right:8px"></i>
                        No students match your search.
                    </td>
                </tr>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div><!-- /page -->

<script>
/* ══ EXPORT DROPDOWN — click to open / click outside to close ══ */
const exportToggle = document.getElementById('exportToggle');
const exportPanel  = document.getElementById('exportPanel');

exportToggle.addEventListener('click', function(e) {
    e.stopPropagation();
    const isOpen = exportPanel.classList.contains('open');
    if (isOpen) {
        closeExport();
    } else {
        exportPanel.classList.add('open');
        exportToggle.classList.add('open');
    }
});

/* Click anywhere outside → close */
document.addEventListener('click', function(e) {
    if (!exportToggle.contains(e.target) && !exportPanel.contains(e.target)) {
        closeExport();
    }
});

/* Escape key → close */
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeExport();
});

function closeExport() {
    exportPanel.classList.remove('open');
    exportToggle.classList.remove('open');
}


/* ══ SEARCH FILTER ══ */
document.getElementById('searchBox').addEventListener('keyup', function() {
    const filter  = this.value.toLowerCase().trim();
    const rows    = document.querySelectorAll('.search-row');
    const noRes   = document.getElementById('no-results');
    let   visible = 0;

    rows.forEach(row => {
        const match = row.innerText.toLowerCase().includes(filter);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
    });

    noRes.style.display = (visible === 0) ? 'table-row' : 'none';
});


/* ══ PDF EXPORT ══ */
function savePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(14);
    doc.text('Registered Students Report', 14, 16);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(100);
    doc.text('Generated: ' + new Date().toLocaleString(), 14, 23);

    doc.autoTable({
        html: '#dataTable',
        startY: 28,
        didParseCell: function(data) {
            /* Remove Action column (index 4) */
            if (data.column.index === 4) data.cell.text = [''];
        },
        headStyles: { fillColor: [13, 17, 23], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [246, 248, 250] },
        styles: { fontSize: 9, cellPadding: 5 },
    });

    doc.save('Registered_Students.pdf');
}


/* ══ EXCEL EXPORT ══ */
function saveExcel() {
    const table = document.querySelector('#dataTable').cloneNode(true);
    /* Remove Action column */
    table.querySelectorAll('tr').forEach(r => {
        if (r.cells[4]) r.deleteCell(4);
    });

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.table_to_sheet(table);
    XLSX.utils.book_append_sheet(wb, ws, 'Students');
    XLSX.writeFile(wb, 'Registered_Students.xlsx');
}
</script>
</body>
</html>