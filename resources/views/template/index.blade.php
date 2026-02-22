<!DOCTYPE html>
<html lang="fr">
  <head>
    @include('template.partials._head')
  </head>
  <body class="bg-gray-800 text-white font-sans">
    <!-- Header -->
    <header
      class="bg-gray-900 shadow-lg relative top-8"
      x-data="{ open: false, loggedIn: true, userMenuOpen: false }"
    >
    @include('template.partials._header')
    </header>
    
    <!-- Main Content -->
    @include('template.partials._main')
    

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8">
    @include('template.partials._footer')
    </footer>
  </body>
</html>

