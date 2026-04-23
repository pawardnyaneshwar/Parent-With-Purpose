/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/Views/**/*.php",     // ✅ Include all CI4 view files
    "./public/**/*.html",       // (optional)
    "./resources/**/*.js",      // (optional, for JS components)
  ],
  theme: {
    extend: {},
  },
  plugins: [],
};
