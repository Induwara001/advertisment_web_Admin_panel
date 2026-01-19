<?php
include '../controllers/AdminController.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Manage Users</title>
    <style>
        /* --- INTERNAL CSS --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f6f9; 
            color: #333;
            padding: 40px;
        }

        /* Navigation */
        .nav { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; background: white; padding: 20px; 
            border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .nav h2 { font-size: 24px; color: #444; }
        .nav a { 
            color: #dc3545; text-decoration: none; font-weight: 600; 
            padding: 8px 16px; border: 1px solid #dc3545; border-radius: 4px; 
            transition: all 0.3s ease;
        }
        .nav a:hover { background-color: #dc3545; color: white; }

        /* Dashboard Cards */
        .dashboard { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; margin-bottom: 40px; 
        }
        .card { 
            background: white; padding: 25px; border-radius: 8px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; 
            border-top: 4px solid transparent; 
        }
        .card h1 { font-size: 36px; font-weight: 700; margin-bottom: 5px; }
        .card h3 { font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 1px; }

        .card-users { border-top-color: #007bff; }
        .card-users h1 { color: #007bff; }
        .card-ads { border-top-color: #28a745; }
        .card-ads h1 { color: #28a745; }
        .card-reports { border-top-color: #dc3545; }
        .card-reports h1 { color: #dc3545; }
        .card-reports a { color: #dc3545; font-weight: bold; text-decoration: none; font-size: 12px; }

        /* Table Wrapper */
        .table-wrapper {
            max-height: 500px; overflow-y: auto; background: white; 
            border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        thead th { 
            background-color: #343a40; color: white; position: sticky; top: 0; 
            padding: 15px 20px; text-align: left; font-size: 13px; z-index: 1;
        }
        tbody td { padding: 15px 20px; border-bottom: 1px solid #eee; }
        tbody tr:hover { background-color: #f8f9fa; transition: background-color 0.2s; }

        /* Status Badges */
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .status-active { background-color: #e6f9ed; color: #28a745; }
        .status-banned { background-color: #fdeaea; color: #dc3545; }

        /* Buttons */
        .btn { 
            padding: 6px 12px; text-decoration: none; border-radius: 4px; 
            font-size: 12px; font-weight: 500; margin-right: 5px; display: inline-block;
            transition: opacity 0.2s; color: white;
        }
        .btn:hover { opacity: 0.85; }
        
        .btn-ban { background-color: #ffc107; color: #333; }
        .btn-active { background-color: #28a745; }
        .btn-delete { background-color: #dc3545; }

        /* --- NEW BUTTONS FOR PROMOTION --- */
        .btn-promote { background-color: #6f42c1; } /* Purple for Promote */
        .btn-demote { background-color: #6c757d; }  /* Grey for Demote */

        .role-admin { color: #007bff; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body>

    <div class="nav">
        <h2>Admin Dashboard</h2>
        <a href="login.php">Logout</a>
    </div>

    <div class="dashboard">
        <div class="card card-users">
            <h3>Registered Users</h3>
            <h1><?php echo $total_users; ?></h1>
        </div>
        <div class="card card-ads">
            <h3>Active Ads</h3>
            <h1><?php echo $total_ads; ?></h1>
        </div>
        <div class="card card-reports">
            <h3>Reports</h3>
            <h1><?php echo $total_reports; ?></h1>
            <br>
            <a href="admin_reports.php">View Reports</a>
        </div>
    </div>

    <h3>Manage Accounts</h3>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="min-width: 250px;">Actions</th> </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    
                    <td>
                        <?php if($row['role'] == 'admin'): ?>
                            <span class="role-admin">ADMIN</span>
                        <?php else: ?>
                            User
                        <?php endif; ?>
                    </td>
                    
                    <td>
                        <span class="status-badge <?php echo ($row['status'] == 'banned') ? 'status-banned' : 'status-active'; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($row['id'] != $_SESSION['user_id']): ?>
                            
                            <?php if ($row['role'] == 'user'): ?>
                                <a href="../controllers/AdminController.php?action=promote&id=<?php echo $row['id']; ?>" 
                                   class="btn btn-promote" onclick="return confirm('Make this user an ADMIN?');">
                                   Make Admin
                                </a>
                            <?php else: ?>
                                <a href="../controllers/AdminController.php?action=demote&id=<?php echo $row['id']; ?>" 
                                   class="btn btn-demote" onclick="return confirm('Remove Admin rights?');">
                                   Remove Admin
                                </a>
                            <?php endif; ?>

                            <?php if ($row['status'] == 'active'): ?>
                                <a href="../controllers/AdminController.php?action=ban&id=<?php echo $row['id']; ?>" 
                                   class="btn btn-ban" onclick="return confirm('Ban this user?');">Ban</a>
                            <?php else: ?>
                                <a href="../controllers/AdminController.php?action=activate&id=<?php echo $row['id']; ?>" 
                                   class="btn btn-active">Active</a>
                            <?php endif; ?>

                            <a href="../controllers/AdminController.php?action=delete&id=<?php echo $row['id']; ?>" 
                               class="btn btn-delete" onclick="return confirm('Permanently delete?');">Delete</a>

                        <?php else: ?>
                            <span style="color: #aaa; font-style: italic;">(You)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>