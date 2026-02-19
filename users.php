<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>

    <!-- External Libraries -->
   

<style>
/* -------------------------------------------------------
   MERGED MODERN UI THEME  (GLASS + NEON + MODERN TABLE)
------------------------------------------------------ */
:root {
    --primary: #4f46e5;
    --primary-light: #6366f1;
    --secondary: #3b82f6;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --info: #0ea5e9;
    --dark: #111827;
    --light: #f9fafb;
    --gray: #6b7280;
    --gray-light: #e5e7eb;

    --radius: 14px;
    --transition: .3s ease;
    --shadow: 0 10px 30px rgba(0,0,0,0.08);

    /* Glass UI */
    --glass-bg: rgba(255,255,255,0.7);
    --glass-border: rgba(255,255,255,0.3);
}

/* Reset */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Body */
body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #eef2ff, #f0f9ff);
    padding: 1.5rem;
    color: var(--dark);
}

/* Container */
.container-fluid {
    max-width: 1400px;
    margin: auto;
}

/* Header Section */
.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
}

/* Modern Button */
.btn-modern {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: #fff;
    border: none;
    padding: 0.75rem 1.7rem;
    border-radius: var(--radius);
    font-weight: 600;
    box-shadow: 0 8px 25px rgba(99,102,241,0.35);
    transition: var(--transition);
}

.btn-modern:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, var(--primary-light), var(--primary));
}

/* Cards */
.card-modern {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(10px);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.card-modern:hover {
    transform: translateY(-5px);
}

/* Card Header */
.card-header-modern {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    padding: 1.5rem;
    border-bottom: none;
}

.card-title-modern {
    font-size: 1.4rem;
    font-weight: 600;
}

/* Stats Cards */
.stats-card {
    padding: 2rem;
    text-align: center;
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.stats-card:hover { transform: translateY(-4px); }

.stats-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin: auto;
    font-size: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stats-icon.admin { background: rgba(79,70,229,0.12); color: var(--primary); }
.stats-icon.staff { background: rgba(16,185,129,0.12); color: var(--success); }
.stats-icon.alumni { background: rgba(245,158,11,0.12); color: var(--warning); }

.stats-number { font-size: 2.3rem; font-weight: 700; }

/* Modern Table */
.table-modern {
    width: 100%;
    background: #fff;
    border-radius: var(--radius);
    overflow: hidden;
}

.table-modern thead {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    color: var(--dark);
}

.table-modern tbody tr:hover {
    background: rgba(99,102,241,0.08);
    transition: .25s;
}

/* Badges */
.badge-modern {
    padding: 0.45rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.badge-admin { background: rgba(79,70,229,0.12); color: var(--primary); }
.badge-staff { background: rgba(16,185,129,0.12); color: var(--success); }
.badge-alumni { background: rgba(245,158,11,0.12); color: var(--warning); }

/* Action Buttons */
.action-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    transition: var(--transition);
}

.action-btn.edit { background: var(--info); }
.action-btn.delete { background: var(--danger); }

.action-btn:hover { transform: scale(1.12); }

/* Mobile */
@media(max-width: 768px) {
    .header-section { flex-direction: column; gap: 1rem; }
}
</style>
</head>

<body>
<div class="container-fluid">

    <!-- HEADER -->
    <div class="header-section">
        <h1 class="page-title"><i class="fas fa-users"></i> User Management</h1>
        <button class="btn btn-modern" id="new_user"><i class="fas fa-plus"></i> New User</button>
    </div>

    <!-- STATS -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stats-card">
                <div class="stats-icon admin"><i class="fas fa-user-shield"></i></div>
                <div class="stats-number">3</div>
                <div class="stats-label">Administrators</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stats-card">
                <div class="stats-icon staff"><i class="fas fa-user-tie"></i></div>
                <div class="stats-number">5</div>
                <div class="stats-label">Staff Members</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stats-card">
                <div class="stats-icon alumni"><i class="fas fa-user-graduate"></i></div>
                <div class="stats-number">12</div>
                <div class="stats-label">Alumni</div>
            </div>
        </div>
    </div>

    <!-- USERS TABLE -->
    <div class="card card-modern animate__animated animate__fadeIn">
        <div class="card-header-modern">
            <h2 class="card-title-modern">
                <i class="fas fa-list"></i> All Users
            </h2>
        </div>

        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table table-modern" id="usersTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- SAMPLE DATA -->
                        <tr>
                            <td>1</td>
                            <td>John Smith</td>
                            <td>john.smith</td>
                            <td><span class="badge-modern badge-admin">Admin</span></td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
$(document).ready(function() {

    $('#usersTable').DataTable({
        "pageLength": 10,
        "language": {
            "search": "<i class='fas fa-search'></i>",
            "searchPlaceholder": "Search users..."
        }
    });

    $('#new_user').click(function() {
        alert("New User Modal");
    });

});
</script>

</body>
</html>
