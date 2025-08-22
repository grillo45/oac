// tailwind.config.js
/** @type {import('tailwindcss').Config} */
module.exports = {
  // Configura el modo oscuro para que funcione con una clase CSS (ej. 'dark' en el <html>)
  darkMode: 'class',

  // Define los archivos donde Tailwind buscará clases para generar el CSS final
  content: [
    './resources/**/*.blade.php', // Todas tus vistas Blade
    './resources/**/*.js',        // Tus archivos JavaScript
    './resources/**/*.vue',       // Si usas Vue.js
  ],
  theme: {
    extend: {
      // Aquí puedes extender el tema de Tailwind si lo necesitas (colores, fuentes, etc.)
      // Por ejemplo, si usas una fuente específica:
      // fontFamily: {
      //   sans: ['Inter', 'sans-serif'],
      // },
    },
  },
  plugins: [],
}
