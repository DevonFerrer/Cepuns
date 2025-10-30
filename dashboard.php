<?php

$pagina_actual = 'dashboard'; 
$path_prefix = ''; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Dashboard</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php 
        
        include $path_prefix . 'includes/sidebar.php'; 
        ?>
        <main class="main-content">
            <h1>Dashboard</h1>
            </main>
    </div>
</body>
</html>