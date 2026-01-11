document.addEventListener('DOMContentLoaded', function () {
    const themeToggleButton = document.getElementById('theme-toggle');
    const body = document.body;
    const navbar = document.getElementById('main-navbar');

    // --- Funciones de ayuda para Cookies ---
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
    }

    function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // --- Lógica del Tema ---

    function setTheme(theme) {
        // 1. Actualizar clase del body
        body.classList.remove('light-theme', 'dark-theme');
        body.classList.add(theme + '-theme');

        // 2. Guardar el tema en una cookie
        setCookie('theme', theme, 365); 

        // 3. Actualizar el botón
        const sunIcon = `<img src="img/sol.png" alt="Switch to light theme" width="20" height="20">`;
        const moonIcon = `<img src="img/luna.png" alt="Switch to dark theme" width="20" height="20">`;
        
        // 4. Actualizar clases de la barra de navegación y el icono del botón
        if (theme === 'dark') {
            themeToggleButton.innerHTML = sunIcon;
            navbar.classList.remove('navbar-light');
            navbar.classList.add('navbar-dark');
        } else {
            themeToggleButton.innerHTML = moonIcon;
            navbar.classList.remove('navbar-dark');
            navbar.classList.add('navbar-light');
        }
    }

    // Al hacer clic en el botón, cambiar el tema
    themeToggleButton.addEventListener('click', function () {
        const newTheme = body.classList.contains('light-theme') ? 'dark' : 'light';
        setTheme(newTheme);
    });

    // Sincronizar el botón con el estado inicial
    const initialTheme = body.classList.contains('dark-theme') ? 'dark' : 'light';
    const sunIcon = `<img src="img/sol.png" alt="Switch to light theme" width="20" height="20">`;
    const moonIcon = `<img src="img/luna.png" alt="Switch to dark theme" width="20" height="20">`;
    
    if (initialTheme === 'dark') {
        themeToggleButton.innerHTML = sunIcon;
    } else {
        themeToggleButton.innerHTML = moonIcon;
    }
});
