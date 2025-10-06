<!-- sidebar.php -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="products.php">Add Products</a></li>
            <li><a href="services.php">Add Services</a></li>
            <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<style>
    .sidebar {
        width: 220px;
        height: 100vh;
        background: #0c084b;
        color: #fff;
        position: fixed;
        top: 0;
        left: 0;
        padding: 20px;
    }

    .sidebar h2 {
        font-size: 20px;
        margin-bottom: 20px;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin: 15px 0;
    }

    .sidebar ul li a {
        color: #fff;
        text-decoration: none;
        font-size: 16px;
        transition: 0.3s;
    }

    .sidebar ul li a:hover {
        color: #ffca28;
    }

    /* shift main content when sidebar is present */
    .content {
        margin-left: 240px;
        padding: 20px;
    }
</style>
