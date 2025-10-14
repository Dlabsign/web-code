/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./views/**/*.php",
    "./widgets/**/*.php",
    "./components/**/*.php",
    "./layouts/**/*.php",
    "./**/*.php", // menangkap semua file PHP (opsional tapi membantu)
    "./web/js/**/*.js"],

  theme: {
    extend: {},
  },
  plugins: [],
}

