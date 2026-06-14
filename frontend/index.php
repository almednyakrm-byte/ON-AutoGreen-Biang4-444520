<?php
// استدعاء API للحصول على البيانات
$vehicles = json_decode(file_get_contents('http://example.com/api/vehicles.php'), true);
$drivers = json_decode(file_get_contents('http://example.com/api/drivers.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center mb-4">المركبات</h1>
        <ul>
            <?php foreach ($vehicles as $vehicle) { ?>
                <li><?php echo $vehicle['name']; ?></li>
            <?php } ?>
        </ul>
        <h1 class="text-3xl text-center mb-4 mt-10">السائقين</h1>
        <ul>
            <?php foreach ($drivers as $driver) { ?>
                <li><?php echo $driver['name']; ?></li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API للحصول على البيانات بشكل ديناميكي
        fetch('http://example.com/api/vehicles.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>