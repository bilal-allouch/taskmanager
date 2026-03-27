// ════════════════════════════════
// TaskManager — app.js
// ════════════════════════════════

document.addEventListener('DOMContentLoaded', function () {

    // ── 1. Validation formulaire Inscription ──
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {

            const firstName = document.getElementById('first_name').value.trim();
            const lastName  = document.getElementById('last_name').value.trim();
            const email     = document.getElementById('email').value.trim();
            const password  = document.getElementById('password').value;
            const confirm   = document.getElementById('confirm_password').value;

            // Champs vides
            if (!firstName || !lastName || !email || !password || !confirm) {
                e.preventDefault();
                showError('register-error', 'Veuillez remplir tous les champs.');
                return;
            }

            // Format email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                showError('register-error', 'Adresse email invalide.');
                return;
            }

            // Longueur mot de passe
            if (password.length < 8) {
                e.preventDefault();
                showError('register-error', 'Le mot de passe doit contenir au moins 8 caractères.');
                return;
            }

            // Confirmation mot de passe
            if (password !== confirm) {
                e.preventDefault();
                showError('register-error', 'Les mots de passe ne correspondent pas.');
                return;
            }
        });
    }

    // ── 2. Validation formulaire Connexion ──
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {

            const email    = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                showError('login-error', 'Veuillez remplir tous les champs.');
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                showError('login-error', 'Adresse email invalide.');
                return;
            }
        });
    }

    // ── 3. Validation formulaire Créer une tâche ──
    const taskForm = document.getElementById('task-form');
    if (taskForm) {
        taskForm.addEventListener('submit', function (e) {

            const title      = document.getElementById('title').value.trim();
            const categoryId = document.getElementById('category_id').value;

            if (!title) {
                e.preventDefault();
                showError('task-error', 'Le titre de la tâche est obligatoire.');
                return;
            }

            if (!categoryId) {
                e.preventDefault();
                showError('task-error', 'Veuillez choisir une catégorie.');
                return;
            }
        });
    }

    // ── 4. Confirmation suppression ──
    const deleteLinks = document.querySelectorAll('.btn-delete');
    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')) {
                e.preventDefault();
            }
        });
    });

    // ── 5. Bouton retour en haut de page ──
    const btnTop = document.getElementById('btn-top');
    if (btnTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                btnTop.style.display = 'block';
            } else {
                btnTop.style.display = 'none';
            }
        });

        btnTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── 6. Menu burger mobile ──
    const burgerBtn  = document.getElementById('burger-btn');
    const burgerMenu = document.getElementById('burger-menu');
    if (burgerBtn && burgerMenu) {
        burgerBtn.addEventListener('click', function () {
            if (burgerMenu.style.display === 'block') {
                burgerMenu.style.display = 'none';
            } else {
                burgerMenu.style.display = 'block';
            }
        });
    }

    // ── 7. Mettre le nom en majuscules (champs prénom/nom) ──
    const firstNameInput = document.getElementById('first_name');
    if (firstNameInput) {
        firstNameInput.addEventListener('blur', function () {
            this.value = capitalize(this.value);
        });
    }

    const lastNameInput = document.getElementById('last_name');
    if (lastNameInput) {
        lastNameInput.addEventListener('blur', function () {
            this.value = this.value.toUpperCase();
        });
    }

});

// ════════════════════════════════
// FONCTIONS UTILITAIRES
// ════════════════════════════════

// Afficher un message d'erreur JS
function showError(elementId, message) {
    let errorDiv = document.getElementById(elementId);

    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.id = elementId;
        errorDiv.className = 'alert alert-error';

        const form = document.querySelector('form');
        form.insertBefore(errorDiv, form.firstChild);
    }

    errorDiv.textContent = message;
    errorDiv.style.display = 'block';

    // Scroll vers l'erreur
    errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Mettre la première lettre en majuscule
function capitalize(str) {
    if (!str) return str;
    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}
