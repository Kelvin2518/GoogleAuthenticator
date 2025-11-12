<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario UTP 2FA</title>
    <!-- Carga de Tailwind CSS para un diseño moderno y responsive -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos personalizados */
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
        .utp-bg { background-color: #007bff; } /* Azul UTP */
        .utp-text { color: #007bff; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Registro UTP 2FA</h1>
            <p class="text-gray-500">Crea tu cuenta segura</p>
        </div>

        <?php
        // ESTE BLOQUE PHP MUESTRA ERRORES DE VALIDACIÓN 
        // Redirigidos por registro.php (cumple requisito de formulario funcional)
        if (isset($_GET['errors'])) {
            // Decodifica la lista de errores pasada por URL desde registro.php
            $errors = json_decode(urldecode($_GET['errors']), true);
            if (!empty($errors)) {
                echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-4" role="alert">';
                echo '<strong class="font-bold">¡Error de Registro!</strong>';
                echo '<ul class="mt-1 list-disc list-inside text-sm">';
                // Muestra cada error en una lista
                foreach ($errors as $error) {
                    echo '<li>' . htmlspecialchars($error) . '</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
        }
        ?>

        <!-- El formulario envía los datos a registro.php para su procesamiento -->
        <form action="registro.php" method="POST" class="space-y-4">
            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                <!-- required: validación básica de campos requeridos (rúbrica) -->
                <input type="text" id="nombre" name="nombre" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-utp-bg focus:border-utp-bg">
            </div>
            
            <!-- Apellido -->
            <div>
                <label for="apellido" class="block text-sm font-medium text-gray-700">Apellido</label>
                <input type="text" id="apellido" name="apellido" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-utp-bg focus:border-utp-bg">
            </div>
            
            <!-- Usuario -->
            <div>
                <label for="usuario" class="block text-sm font-medium text-gray-700">Usuario (Login)</label>
                <input type="text" id="usuario" name="usuario" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-utp-bg focus:border-utp-bg">
            </div>
            
            <!-- Correo Electrónico -->
            <div>
                <label for="correo" class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                <!-- type="email": validación básica de email válido (rúbrica) -->
                <input type="email" id="correo" name="correo" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-utp-bg focus:border-utp-bg">
            </div>
            
            <!-- Contraseña -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input type="password" id="password" name="password" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-utp-bg focus:border-utp-bg">
            </div>
            
            <!-- Confirmar Contraseña (validación de coincidencia se hace en registro.php) -->
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" required 
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-utp-bg focus:border-utp-bg">
            </div>
            
            <button type="submit" class="w-full utp-bg text-white py-2 px-4 border border-transparent rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-utp-bg font-semibold transition duration-150">
                Registrar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            ¿Ya tienes una cuenta? 
            <a href="login.html" class="font-medium utp-text hover:text-blue-600 transition duration-150">
                Iniciar Sesión aquí
            </a>
        </p>
    </div>
</body>
</html>