module.exports = {
  content: [
    './resources/**/*.{js,ts,jsx,tsx,vue,html}',
    './public/index.html',
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
};
