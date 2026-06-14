<?php
// استدعاء API لتسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $response = json_decode(file_get_contents('http://example.com/api/auth.php?username=' . $username . '&password=' . $password), true);
    if ($response['success']) {
        // تسجيل الدخول بنجاح
    } else {
        // خطأ في تسجيل الدخول
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center mb-4">تسجيل الدخول</h1>
        <form method="post">
            <input type="text" name="username" placeholder="اسم المستخدم" class="block w-full p-2 mb-4">
            <input type="password" name="password" placeholder="كلمة المرور" class="block w-full p-2 mb-4">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل الدخول</button>
        </form>
    </div>
    <script>
        // استدعاء API لتسجيل الدخول بشكل ديناميكي
        const loginForm = document.querySelector('form');
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.querySelector('input[name="username"]').value;
            const password = document.querySelector('input[name="password"]').value;
            fetch('http://example.com/api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            })
                .then(response => response.json())
                .then(data => console.log(data));
        });
    </script>
</body>
</html>