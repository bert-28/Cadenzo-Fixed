<?php
$page_title = "Home";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div style="background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 4rem 2rem; border-radius: 8px; text-align: center; margin-bottom: 3rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h1 style="font-size: 3rem; margin-bottom: 1rem; letter-spacing: 1px;">CADENZO ™</h1>
    <p style="font-size: 1.2rem; color: #bdc3c7; max-width: 600px; margin: 0 auto 2rem auto; line-height: 1.6;">
        Eliminating instrument ghost-stock overselling with unified real-time SQLite inventory tracking.
    </p>
    <a href="shop.php" class="btn btn-accent" style="font-size: 1.1rem; padding: 1rem 2.5rem;">Explore Live Showroom Catalog</a>
</div>

<h2 style="color: var(--primary-color); margin-bottom: 1.5rem; border-left: 5px solid var(--accent-color); padding-left: 0.5rem;">Browse Departments</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">

    <div style="background: white; border-radius: 6px; padding: 2rem; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-top: 4px solid var(--primary-color);">
        <h3 style="margin-bottom: 0.5rem; color: var(--primary-color);">Guitars</h3>
        <p style="color:#7f8c8d; font-size:0.9rem; margin-bottom:1.5rem;">Electric strings and vintage acoustic models.</p>
        <a href="shop.php?category=guitars" style="color: var(--accent-color); text-decoration: none; font-weight: bold; font-size: 0.95rem;">View Inventory &rarr;</a>
    </div>

    <div style="background: white; border-radius: 6px; padding: 2rem; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-top: 4px solid var(--primary-color);">
        <h3 style="margin-bottom: 0.5rem; color: var(--primary-color);">Percussion / Drums</h3>
        <p style="color:#7f8c8d; font-size:0.9rem; margin-bottom:1.5rem;">Stage kits and performance setups.</p>
        <a href="shop.php?category=drums" style="color: var(--accent-color); text-decoration: none; font-weight: bold; font-size: 0.95rem;">View Inventory &rarr;</a>
    </div>

    <div style="background: white; border-radius: 6px; padding: 2rem; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-top: 4px solid var(--primary-color);">
        <h3 style="margin-bottom: 0.5rem; color: var(--primary-color);">Keyboards</h3>
        <p style="color:#7f8c8d; font-size:0.9rem; margin-bottom:1.5rem;">Digital workstations and synthesis units.</p>
        <a href="shop.php?category=keyboards" style="color: var(--accent-color); text-decoration: none; font-weight: bold; font-size: 0.95rem;">View Inventory &rarr;</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
