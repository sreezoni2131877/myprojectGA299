<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
  header("Location: dashboard.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Drishti - Empowering the Blind</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Identity Services -->
  <script src="https://accounts.google.com/gsi/client" async defer></script>

  <script>
    function handleCredentialResponse(response) {
      const id_token = response.credential;

      // Send the ID token to the backend
      fetch('google_auth.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_token: id_token })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.href = 'dashboard.php';
        } else {
          alert('Google Sign-In failed: ' + data.message);
        }
      })
      .catch(err => {
        console.error('Error:', err);
        alert('An error occurred during Google Sign-In.');
      });
    }

    window.onload = function () {
      google.accounts.id.initialize({
        client_id: '194529553924-pcsveh5giknmjep13jdtc9g4o4v4dddv.apps.googleusercontent.com',
        callback: handleCredentialResponse
      });
      google.accounts.id.renderButton(
        document.getElementById("googleSignInBtn"),
        { theme: "outline", size: "large", width: '100%' }
      );
    };
  </script>
</head>

<body class="bg-gradient-to-b from-blue-600 to-blue-800 min-h-screen flex flex-col items-center justify-center text-white">

  <div class="text-center mb-8">
    <img src="https://cdn-icons-png.flaticon.com/512/1034/1034100.png" alt="Drishti Logo" class="mx-auto w-16 h-16 mb-2">
    <h1 class="text-4xl font-bold">drishti</h1>
    <p class="text-lg mt-2">Empowering the Blind Through Real-Time Object Detection</p>
  </div>

  <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md text-gray-700">
    <h2 class="text-2xl font-bold text-center mb-6">Welcome Back</h2>

    <!-- Traditional Login Form -->
    <form method="POST" action="login.php">
      <input name="username" type="text" placeholder="Username or Email" required class="w-full px-4 py-3 mb-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <input name="password" type="password" placeholder="Password" required class="w-full px-4 py-3 mb-6 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-700 text-white font-semibold py-3 rounded-lg hover:from-blue-600 hover:to-blue-800 transition">LOG IN</button>
    </form>

    <!-- Google Sign-In -->
    <div class="mt-6" id="googleSignInBtn"></div>
  </div>

</body>
</html>
