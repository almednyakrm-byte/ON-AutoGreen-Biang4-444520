<?php
// استدعاء API للحصول على قائمة المسارات
$routes = json_decode(file_get_contents('http://example.com/api/routes.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المسارات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center mb-4">قائمة المسارات</h1>
        <ul>
            <?php foreach ($routes as $route) { ?>
                <li><?php echo $route['name']; ?></li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API للحصول على قائمة المسارات بشكل ديناميكي
        fetch('http://example.com/api/routes.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>