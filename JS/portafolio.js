/* ============================================
   Configuración de Tailwind CSS
   Añade colores personalizados y animaciones
============================================ */
tailwind.config = {
  theme: {
    extend: {
      colors: {
        azul: '#2563eb',
        azulOscuro: '#1e40af',
      },
      animation: {
        fadeInDown: 'fadeInDown 0.6s ease-out forwards',
        fadeIn: 'fadeIn 0.8s ease-out forwards',
      },
      keyframes: {
        fadeInDown: {
          '0%': { opacity: '0', transform: 'translateY(-20px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
      }
    }
  }
};


/* ============================================
   Contadores Animados
   Incrementan los números desde 0 hasta su valor objetivo
============================================ */
document.addEventListener('DOMContentLoaded', () => {
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    const updateCount = () => {
      const target = +counter.getAttribute('data-target');
      const count = +counter.innerText;
      const speed = 100; // menor = más rápido

      const increment = target / speed;

      if (count < target) {
        counter.innerText = Math.ceil(count + increment);
        setTimeout(updateCount, 30);
      } else {
        counter.innerText = target;
      }
    };
    updateCount();
  });
});


/* ============================================
   Sistema de Galerías con Filtros
   Cambia la galería visible según el botón pulsado
============================================ */
const botones = document.querySelectorAll('.btn-sistema');
const galerias = document.querySelectorAll('.galeria-sistema');

botones.forEach(btn => {
  btn.addEventListener('click', () => {
    // Actualizar estilos y accesibilidad de los botones
    botones.forEach(b => {
      b.classList.remove('bg-cyan-500', 'text-white');
      b.classList.add('bg-gray-300', 'text-gray-700');
      b.setAttribute('aria-selected', 'false');
    });

    btn.classList.add('bg-cyan-500', 'text-white');
    btn.classList.remove('bg-gray-300', 'text-gray-700');
    btn.setAttribute('aria-selected', 'true');

    // Mostrar solo la galería seleccionada
    const sistema = btn.getAttribute('data-sistema');
    galerias.forEach(g => {
      g.classList.toggle('hidden', g.getAttribute('data-sistema') !== sistema);
    });
  });
});


/* ============================================
   Modal para Ampliar Imágenes
   Permite abrir una imagen en una vista modal
============================================ */
const modal = document.getElementById('modal-img');
const modalImg = document.getElementById('modal-img-src');
const modalClose = document.getElementById('modal-close');

document.querySelectorAll('.galeria-sistema img').forEach(img => {
  img.addEventListener('click', () => {
    modalImg.src = img.src;
    modal.classList.remove('hidden');
  });
});

modalClose.addEventListener('click', () => {
  modal.classList.add('hidden');
  modalImg.src = '';
});

// Cerrar modal al hacer click fuera de la imagen
modal.addEventListener('click', (e) => {
  if (e.target === modal) {
    modal.classList.add('hidden');
    modalImg.src = '';
  }
});


/* ============================================
   Menú Móvil
   Muestra y oculta el menú en dispositivos pequeños
============================================ */
const btnMenu = document.getElementById('btn-menu');
const menuMovil = document.getElementById('menu-movil');

let menuAbierto = false;
btnMenu.addEventListener('click', () => {
  menuMovil.classList.toggle('max-h-0', menuAbierto);
  menuMovil.classList.toggle('max-h-96', !menuAbierto);
  menuAbierto = !menuAbierto;
});
