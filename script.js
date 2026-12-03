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
