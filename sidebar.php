<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ges-Livres — Tableau de bord</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/iconify/3.1.1/iconify.min.js" integrity="sha512-oQ1yQwSEIc9CTcK7pffEyS8fxom2iUWQrALk3j3+wfdSDjQ77EZbzGMGe2ZYmfoC8M9vR47apbS1ZYbW05y/pg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ink: {
              DEFAULT: '#1B2A4A',
              900: '#141F38',
              800: '#1B2A4A',
              700: '#243863'
            },
            brass: {
              DEFAULT: '#B8863E',
              50: '#FBF4E7',
              100: '#F3E2C1',
              400: '#C99B4F',
              600: '#B8863E',
              700: '#93692F'
            },
            paper: '#F5F1E7',
            forest: '#2F6F4E',
            plum: '#5B4B8A',
          },
          fontFamily: {
            display: ['Fraunces', 'serif'],
            sans: ['Inter', 'sans-serif'],
          },
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #F5F1E7;
    }

    .spine::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 6px;
      background: linear-gradient(180deg, var(--tw-gradient-stops));
    }
  </style>
</head>

<body class="font-sans text-ink-900 antialiased">

  <div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 shrink-0 bg-ink-800 text-paper flex flex-col fixed inset-y-0 left-0">
      <div class="h-16 flex items-center gap-2 px-6 border-b border-paper/10">
        <span class="font-display text-2xl"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 512 512">
	<path d="M0 0h512v512H0z" fill="none" />
	<path fill="#fff" d="M256 368a16 16 0 0 1-7.94-2.11L108 285.84a8 8 0 0 0-12 6.94V368a16 16 0 0 0 8.23 14l144 80a16 16 0 0 0 15.54 0l144-80a16 16 0 0 0 8.23-14v-75.22a8 8 0 0 0-12-6.94l-140.06 80.05A16 16 0 0 1 256 368" />
	<path fill="#fff" d="M495.92 190.5v-.11a16 16 0 0 0-8-12.28l-224-128a16 16 0 0 0-15.88 0l-224 128a16 16 0 0 0 0 27.78l224 128a16 16 0 0 0 15.88 0L461 221.28a2 2 0 0 1 3 1.74v144.53c0 8.61 6.62 16 15.23 16.43A16 16 0 0 0 496 368V192a15 15 0 0 0-.08-1.5" />
</svg>
</span>
        <span class="font-display text-xl font-semibold tracking-wide">Ges-Etudiants</span>
      </div>

      <nav class="flex-1 px-4 py-6 space-y-1 text-sm font-medium">
        <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-paper/10 text-brass-400">
          <span class="text-base"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
              <path d="M0 0h24v24H0z" fill="none" />
              <path fill="#fff" d="M10 3a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Zm3 1a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1Zm7 7a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1v-8a1 1 0 0 1 1-1Zm-10 4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1Z" />
            </svg>
          </span> Tableau de bord
        </a>
        <a href="listeEtudiant.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-paper/70 hover:bg-paper/5 hover:text-paper transition">
          <span class="text-base">📖</span> Etudiants
        </a>
        <a href="listeFiliere.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-paper/70 hover:bg-paper/5 hover:text-paper transition">
          <span class="text-base">🏷️</span> Filieres
        </a>
        <a href="listeNiveau.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-paper/70 hover:bg-paper/5 hover:text-paper transition">
          <span class="text-base">✍️</span> Niveaux
        </a>
        <a href="listeClasse.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-paper/70 hover:bg-paper/5 hover:text-paper transition">
          <span class="text-base">✍️</span> Classes
        </a>
      </nav>

      <div class="px-6 py-4 border-t border-paper/10 text-xs text-paper/40">
        &copy; 2026 Ges-Etudiants
      </div>
    </aside>