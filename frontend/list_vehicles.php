<?php
// استدعاء API للحصول على قائمة المركبات
$vehicles = json_decode(file_get_contents('http://example.com/api/vehicles.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المركبات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center mb-4">قائمة المركبات</h1>
        <ul>
            <?php foreach ($vehicles as $vehicle) { ?>
                <li><?php echo $vehicle['name']; ?></li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API للحصول على قائمة المركبات بشكل ديناميكي
        fetch('http://example.com/api/vehicles.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>