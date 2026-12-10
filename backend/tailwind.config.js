module.exports = {
    darkMode: 'class',
    presets: [
        require('./presets.js'),
    ],

    safelist: [
        'bg-schemePrimary-red',
        'bg-schemePrimary-blue',
        'bg-schemePrimary-green',
        'bg-schemeTertiary-purple',
        'bg-schemeSecondary-yellow',
        'bg-schemeSecondary-purple',
        'bg-green-700',
        'bg-blue-700',
        'bg-black',
        'bg-gray-300',
        'text-white',
        'text-black',
        'text-schemePrimary-light-gray'
    ],

    content: [
        "./resources/views/**/*.blade.php",
        "./resources/views/**/**/*.blade.php",
        "./resources/assets/js/components/**/*.vue",
        "./modules/Marketplace/Resources/assets/js/views/**/*.vue",
        "./modules/Kpi/Resources/assets/js/components/**/*.vue",
        "./resources/assets/js/**/*.vue",
        "./resources/lang/**/*.php",
        "./vendor/akaunting/laravel-menu/src/Presenters/Admin/Tailwind.php",
        "./safelist.txt",


    ],
    theme: {
        screens: {
            'sm': '640px',
            // => @media (min-width: 640px) { ... }

            'md': '768px',
            // => @media (min-width: 768px) { ... }

            'lg': '1024px',
            // => @media (min-width: 1024px) { ... }

            'xl': '1280px',
            // => @media (min-width: 1280px) { ... }

            '2xl': '1536px',
            // => @media (min-width: 1536px) { ... }
          },
        extend: {

            fontFamily: {
                sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                arabic: ['"IBM Plex Sans Arabic"', 'system-ui', 'sans-serif'],
              },
            colors: {
                'testing': '#935f07',
                'primary': "#45A3FF",
                'black' : '#1F1F1F',
                'secondary': "#45A3FF",
                'pendind':"#F39C11",
                'menu-text-active': '#FFFFFF',
                'schemePrimary': {
                    'blue': '#021DA5',
                    'gray': '#919191',
                    'black': '#0D0D0D',
                    'red': '#CF1020',
                    'green': '#0DF9B3',
                    'light-gray': '#8EA0B9',

                },
                'schemeSecondary': {
                    'green': '#11E3AB',
                    'sky': '#49B8BF',
                    'blue': '#134F88',
                    'gray': '#021ca50d',
                    'purple': '#8950FC',
                    'yellow': '#FFA800',
                },
                'schemeTertiary': {
                    'green': '#12FFC0',
                    'purple': '#0980A8',
                    'blue': '#002AFF'
                },
                'themeColors':{
                    'red': '#C03744',
                },

            },
            backgroundImage: {
        'custom-gradient': 'linear-gradient(92.8deg, #021da5 -80.74%, #11e3ab 128.68%)',
        'menu-gradient': 'linear-gradient(272.86deg, rgba(2, 29, 165, 0.77) -183.17%, rgba(17, 227, 171, 0.27) 219.12%)',
      }
        }
    }
};
