  // Mostrar / ocultar menú móvil
    const btnMenu = document.getElementById('btn-menu');
    const menuMovil = document.getElementById('menu-movil');

    let menuAbierto = false;
    btnMenu.addEventListener('click', () => {
      if (!menuAbierto) {
        menuMovil.classList.remove('max-h-0');
        menuMovil.classList.add('max-h-96');
      } else {
        menuMovil.classList.add('max-h-0');
        menuMovil.classList.remove('max-h-96');
      }
      menuAbierto = !menuAbierto;
    });



