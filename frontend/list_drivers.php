<?php
// استدعاء API للحصول على قائمة السائقين
$drivers = json_decode(file_get_contents('http://example.com/api/drivers.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة السائقين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center mb-4">قائمة السائقين</h1>
        <ul>
            <?php foreach ($drivers as $driver) { ?>
                <li><?php echo $driver['name']; ?></li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API للحصول على قائمة السائقين بشكل ديناميكي
        fetch('http://example.com/api/drivers.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>