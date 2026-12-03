(function () {
  const USERS_DB_KEY = 'casino_mars_users_db_v1';
  const CURRENT_USER_KEY = 'casino_mars_user_v1';

  function getCurrentUser() {
    try {
      return JSON.parse(localStorage.getItem(CURRENT_USER_KEY)) || null;
    } catch (e) {
      return null;
    }
  }

  function getUsersDb() {
    try {
      return JSON.parse(localStorage.getItem(USERS_DB_KEY)) || [];
    } catch (e) {
      return [];
    }
  }

  function updateNavbarAndRoutes() {
    const user = getCurrentUser();
    const topIconsList = document.querySelectorAll('.top-icons');

    topIconsList.forEach((container) => {
      const authLinks = container.querySelectorAll(
        'a[href*="connexion.html"], a[href*="inscription.html"], #navLoginBtn, #navRegisterBtn'
      );

      const existingLogout = container.querySelector('.js-logout-btn');
      const existingBadge = container.querySelector('.js-user-badge');

      if (user && user.name) {
        authLinks.forEach((link) => {
          link.style.display = 'none';
        });

        if (!existingBadge) {
          const campIcon = user.gender === 'marsien' ? '👽' : '👨‍🚀';
          const badge = document.createElement('span');
          badge.className = 'auth-btn js-user-badge';
          badge.style.cursor = 'default';
          badge.style.opacity = '0.92';
          badge.textContent = `${campIcon} ${user.name}`;
          container.appendChild(badge);
        }

        if (!existingLogout) {
          const logoutBtn = document.createElement('button');
          logoutBtn.type = 'button';
          logoutBtn.className = 'auth-btn primary js-logout-btn';
          logoutBtn.textContent = 'Déconnexion';

          logoutBtn.addEventListener('click', () => {
            localStorage.removeItem(CURRENT_USER_KEY);
            window.location.reload();
          });

          container.appendChild(logoutBtn);
        }
      } else {
        authLinks.forEach((link) => {
          link.style.display = '';
        });
        if (existingBadge) existingBadge.remove();
        if (existingLogout) existingLogout.remove();
      }
    });

    // Si l'utilisateur connecté est Martien, bascule automatiquement les liens ayant data-mars-href
    if (user && user.gender === 'marsien') {
      document.querySelectorAll('a[data-mars-href]').forEach((link) => {
        link.setAttribute('href', link.dataset.marsHref);
      });
    }
  }

  const modalLoginForm = document.getElementById('loginForm');
  if (modalLoginForm) {
    modalLoginForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const msg = modalLoginForm.querySelector('.auth-message');
      const data = new FormData(modalLoginForm);
      const email = String(data.get('email') || '').trim().toLowerCase();
      const password = String(data.get('password') || '');

      const found = getUsersDb().find((u) => u.email === email && u.password === password);
      if (!found) {
        if (msg) msg.textContent = 'Identifiants incorrects ou compte inexistant.';
        return;
      }

      localStorage.setItem(CURRENT_USER_KEY, JSON.stringify(found));
      window.location.reload();
    });
  }

  const modalRegisterForm = document.getElementById('registerForm');
  if (modalRegisterForm) {
    modalRegisterForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const msg = modalRegisterForm.querySelector('.auth-message');
      const data = new FormData(modalRegisterForm);
      const name = String(data.get('name') || '').trim();
      const email = String(data.get('email') || '').trim().toLowerCase();
      const password = String(data.get('password') || '');
      const gender = String(data.get('gender') || '');

      if (!name || !email || !password || !gender) return;

      const users = getUsersDb();
      if (users.some((u) => u.email === email)) {
        if (msg) msg.textContent = 'Cette adresse e-mail est déjà utilisée.';
        return;
      }

      const newUser = { name, email, password, gender, balance: 1000 };
      users.push(newUser);
      localStorage.setItem(USERS_DB_KEY, JSON.stringify(users));
      localStorage.setItem(CURRENT_USER_KEY, JSON.stringify(newUser));
      window.location.reload();
    });
  }

  document.addEventListener('DOMContentLoaded', updateNavbarAndRoutes);
})();