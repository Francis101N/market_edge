<?php
ini_set('display_errors', 0);
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="robots" content="noindex,nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | MarketEdge</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #020617;
    }

    .text-gradient {
      background: linear-gradient(90deg, #3b82f6, #60a5fa);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .terminal-glass {
      background: rgba(15, 23, 42, 0.45);
      border: 1px solid rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(24px);
      -webkit-backdrop-filter: blur(24px);
    }

    .input-terminal {
      background-color: rgba(2, 6, 23, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.08);
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .input-terminal:focus {
      border-color: #3b82f6;
      outline: none;
      box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
      background-color: rgba(2, 6, 23, 0.9);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden antialiased">

  <div class="absolute top-1/4 left-1/4 w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[120px] -z-10 pointer-events-none"></div>
  <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-indigo-600/10 rounded-full blur-[120px] -z-10 pointer-events-none"></div>

  <div class="w-full max-w-[440px] relative z-10">

    <form action="proc-login.php" method="POST">

      <div class="terminal-glass rounded-[2rem] p-8 md:p-10 shadow-2xl shadow-black/40 space-y-6">

        <div class="flex flex-col items-center text-center space-y-4">
          <div>
            <img src="../images/market-edgeLOGO.png" alt="MarketEdge Logo" class="w-full h-full object-contain" onerror="this.src='../images/logo.jpeg';">
          </div>
          <br><br>
          <div class="space-y-1.5">
            <h1 class="text-2xl font-black text-white tracking-tight">
              Admin <span class="text-gradient">Console</span>
            </h1>
            <p class="text-xs text-gray-400 max-w-[280px]">
              Secure infrastructure login gateway for MarketEdge administrative parameters.
            </p>
          </div>
        </div>

        <?php if (isset($error)): ?>
          <div class="p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-center text-xs font-semibold shadow-inner" role="alert">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <div class="space-y-4 pt-2">

          <div class="space-y-1.5">
            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block ml-1">Identity handle</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 pointer-events-none text-sm">
                👤
              </span>
              <input type="text"
                name="username"
                class="w-full text-white text-sm rounded-xl pl-11 pr-4 py-3.5 input-terminal"
                placeholder="Enter Username"
                autocomplete="username"
                required>
            </div>
          </div>

          <div class="space-y-1.5">
            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block ml-1">Access Token Key</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 pointer-events-none text-sm">
                🔒
              </span>
              <input type="password"
                name="password"
                class="w-full text-white text-sm rounded-xl pl-11 pr-4 py-3.5 input-terminal"
                placeholder="Enter Password"
                autocomplete="current-password"
                required>
            </div>
          </div>

        </div>

        <div class="pt-2 space-y-4">
          <button type="submit" name="btn" class="w-full bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider py-4 rounded-xl transition duration-200 transform hover:-translate-y-0.5 shadow-lg shadow-blue-600/10 flex items-center justify-center gap-2">
            <span>🔐</span>
            <span>Authenticate Session</span>
          </button>

          <div class="text-[10px] font-bold text-gray-500 uppercase tracking-widest flex items-center justify-center gap-1.5 pt-2 border-t border-white/5">
            <span>🛡️</span>
            <span>Protected Node Link</span>
          </div>
        </div>

      </div>

    </form>

  </div>

</body>

</html>