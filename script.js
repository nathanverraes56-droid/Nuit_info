(() => {
 const overlay = document.getElementById('authOverlay');
 if (!overlay) return;
 const closeBtn = document.getElementById('authClose');
 const loginTab = document.getElementById('loginTab');
 const registerTab = document.getElementById('registerTab');
 const loginForm = document.getElementById('loginForm');
 const registerForm = document.getElementById('registerForm');
 const title = document.getElementById('authTitle');
 const subtitle = document.getElementById('authSubtitle');

 function setMode(mode) {
   const registering = mode === 'register';
   loginForm.hidden = registering;
   registerForm.hidden = !registering;
   loginTab.setAttribute('aria-selected', String(!registering));
   registerTab.setAttribute('aria-selected', String(registering));
   title.textContent = registering ? 'Rejoindre la table' : 'Bienvenue à la table';
   subtitle.textContent = registering ? 'Créez votre espace en quelques instants.' : 'Connectez-vous pour retrouver votre espace.';
   (registering ? registerForm : loginForm).querySelector('input').focus();
 }
 function open(mode) {
   overlay.classList.add('open');
   setMode(mode);
 }
 function close() { overlay.classList.remove('open'); }
 document.querySelectorAll('[data-open-auth]').forEach(button => button.addEventListener('click', () => open(button.dataset.openAuth)));
 closeBtn.addEventListener('click', close);
 loginTab.addEventListener('click', () => setMode('login'));
 registerTab.addEventListener('click', () => setMode('register'));
 overlay.addEventListener('click', event => { if (event.target === overlay) close(); });
 document.addEventListener('keydown', event => { if (event.key === 'Escape') close(); });
 loginForm.addEventListener('submit', event => {
   event.preventDefault();
   loginForm.querySelector('.auth-message').textContent = 'Interface prête : la vérification du compte sera reliée au serveur.';
 });
 registerForm.addEventListener('submit', event => {
   event.preventDefault();
   registerForm.querySelector('.auth-message').textContent = 'Formulaire validé ! Il reste à connecter la création de compte au serveur.';
 });
})();
/* =========================================================
   GESTION GLOBALE DE LA SESSION (Connexion / Déconnexion)
   ========================================================= */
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

  function updateNavbarAuth() {
    const user = getCurrentUser();
    const topIconsList = document.querySelectorAll('.top-icons');

    topIconsList.forEach((container) => {
      // Cible les boutons/liens "Connexion" et "Créer un compte"
      const authLinks = container.querySelectorAll(
        'a[href*="connexion.html"], a[href*="inscription.html"], #navLoginBtn, #navRegisterBtn'
      );

      const existingLogout = container.querySelector('.js-logout-btn');
      const existingBadge = container.querySelector('.js-user-badge');

      if (user && user.name) {
        // 1. Masque Connexion et Créer un compte
        authLinks.forEach((link) => {
          link.style.display = 'none';
        });

        // 2. Affiche le nom et le camp du joueur connecté
        if (!existingBadge) {
          const campIcon = user.gender === 'marsien' ? '👽' : '👨‍🚀';
          const badge = document.createElement('span');
          badge.className = 'auth-btn js-user-badge';
          badge.style.cursor = 'default';
          badge.style.opacity = '0.9';
          badge.textContent = `${campIcon} ${user.name}`;
          container.appendChild(badge);
        }

        // 3. Ajoute le bouton Déconnexion s'il n'existe pas encore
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
        // Non connecté : réaffiche Connexion / Créer un compte et retire Déconnexion
        authLinks.forEach((link) => {
          link.style.display = '';
        });
        if (existingBadge) existingBadge.remove();
        if (existingLogout) existingLogout.remove();
      }
    });
  }

  // Synchronise aussi la modale (#loginForm / #registerForm) si présente sur la page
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

  document.addEventListener('DOMContentLoaded', updateNavbarAuth);
})();
