<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des utilisateurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #af8d78 0%, #d4b5a3 50%, #ffffff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(175, 141, 120, 0.2);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .header-logo {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .header-section h1 {
            color: #af8d78;
            font-size: 1.3rem;
            margin-bottom: 0;
            font-weight: 600;
            flex: 1;
            text-align: center;
        }

        .btn-logout {
            padding: 0.6rem 1.5rem;
            background: #af8d78;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-logout:hover {
            background: #9b7968;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(175, 141, 120, 0.3);
        }

        .footer-section {
            margin-top: 2rem;
            text-align: center;
            padding: 0.5rem;
            color: #999;
            font-size: 0.75rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 8px;
        }

        .search-create-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(175, 141, 120, 0.2);
            backdrop-filter: blur(10px);
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-box {
            flex: 1;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        .search-box input:focus {
            border-color: #af8d78;
            box-shadow: 0 0 0 0.2rem rgba(175, 141, 120, 0.15);
            background-color: white;
            outline: none;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #af8d78;
        }

        .btn-create {
            padding: 0.75rem 2rem;
            background: linear-gradient(135deg, #af8d78, #c5a08c);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(175, 141, 120, 0.3);
        }

        .btn-create:hover {
            background: linear-gradient(135deg, #9b7968, #af8d78);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(175, 141, 120, 0.4);
        }

        .table-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(175, 141, 120, 0.2);
            backdrop-filter: blur(10px);
        }

        .custom-table {
            width: 100%;
            margin: 0;
        }

        .custom-table thead {
            background: linear-gradient(135deg, #af8d78, #c5a08c);
        }

        .custom-table thead th {
            padding: 1rem;
            font-weight: 600;
            color: white;
            text-transform: uppercase;
            font-size: 0.85rem;
            border-bottom: none;
        }

        .custom-table tbody td {
            padding: 1rem;
            vertical-align: middle;
            color: #555;
            border-bottom: 1px solid #f0f0f0;
        }

        .custom-table tbody tr:hover {
            background: rgba(175, 141, 120, 0.05);
        }

        .badge-role {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
            margin-right: 0.5rem;
            margin-bottom: 0.25rem;
        }

        .badge-role:last-child {
            margin-right: 0;
        }

        .badge-admin {
            background: rgba(175, 141, 120, 0.15);
            color: #af8d78;
        }

        .badge-user {
            background: rgba(212, 181, 163, 0.2);
            color: #9b7968;
        }

        .badge-editor {
            background: rgba(197, 160, 140, 0.2);
            color: #8a6f5f;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            padding: 0.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-reset {
            background: #fff3cd;
            color: #856404;
        }

        .btn-reset:hover {
            background: #ffc107;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 40px rgba(175, 141, 120, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #af8d78, #c5a08c);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
            border-bottom: none;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.98);
        }

        .form-label {
            font-weight: 600;
            color: #af8d78;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        .form-control:focus, .form-select:focus {
            border-color: #af8d78;
            box-shadow: 0 0 0 0.2rem rgba(175, 141, 120, 0.15);
            background-color: white;
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #af8d78, #c5a08c);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(175, 141, 120, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #9b7968, #af8d78);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(175, 141, 120, 0.4);
        }

        .btn-secondary {
            padding: 0.75rem 2rem;
            border-radius: 10px;
            background: #f5f5f5;
            color: #666;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
            border-color: #af8d78;
            color: #af8d78;
        }

        /* Pagination */
        .pagination-container {
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination-info {
            color: #666;
        }

        /* Responsive Design pour tous les écrans */

        /* Écrans 4K et Ultra-Larges (3840px et plus) */
        @media (min-width: 3840px) {
            body {
                padding: 40px;
            }
            .container-fluid {
                max-width: 2400px;
            }
            .header-section h1 {
                font-size: 2.5rem;
            }
            .custom-table thead th {
                padding: 1.5rem;
                font-size: 1rem;
            }
            .custom-table tbody td {
                padding: 1.5rem;
                font-size: 1.1rem;
            }
        }

        /* Desktop Large (1920px - 3839px) */
        @media (min-width: 1920px) and (max-width: 3839px) {
            .container-fluid {
                max-width: 1600px;
            }
            .header-section h1 {
                font-size: 2rem;
            }
        }

        /* Desktop Standard (1200px - 1919px) */
        @media (min-width: 1200px) and (max-width: 1919px) {
            .container-fluid {
                max-width: 1400px;
            }
        }

        /* Tablettes paysage (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199px) {
            .container-fluid {
                max-width: 960px;
            }
            .header-section, .search-create-section, .table-container {
                padding: 1.25rem;
            }
        }

        /* Tablettes portrait (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            body {
                padding: 15px;
            }
            .container-fluid {
                max-width: 720px;
            }
            .header-section h1 {
                font-size: 1.5rem;
            }
            .search-create-section {
                flex-direction: column;
                padding: 1.25rem;
            }
            .btn-create {
                width: 100%;
            }
            .custom-table thead th,
            .custom-table tbody td {
                padding: 0.75rem;
                font-size: 0.9rem;
            }
        }

        /* Mobiles larges (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767px) {
            body {
                padding: 10px;
            }
            .header-section h1 {
                font-size: 1.3rem;
            }
            .header-section, .search-create-section {
                padding: 1rem;
            }
            .search-create-section {
                flex-direction: column;
            }
            .btn-create {
                width: 100%;
            }
            .table-container {
                overflow-x: auto;
            }
            .custom-table {
                min-width: 600px;
            }
            .custom-table thead th,
            .custom-table tbody td {
                padding: 0.5rem;
                font-size: 0.85rem;
            }
            .btn-action {
                width: 32px;
                height: 32px;
            }
        }

        /* Mobiles standards (480px - 575px) */
        @media (min-width: 480px) and (max-width: 575px) {
            body {
                padding: 10px;
            }
            .header-section h1 {
                font-size: 1.2rem;
            }
            .header-section, .search-create-section {
                padding: 0.875rem;
            }
            .search-create-section {
                flex-direction: column;
            }
            .btn-create {
                width: 100%;
                padding: 0.65rem 1.5rem;
            }
            .table-container {
                overflow-x: auto;
            }
            .custom-table {
                min-width: 550px;
            }
            .action-buttons {
                gap: 0.3rem;
            }
        }

        /* Petits mobiles (320px - 479px) */
        @media (min-width: 320px) and (max-width: 479px) {
            body {
                padding: 8px;
            }
            .header-section {
                padding: 0.75rem;
            }
            .header-section h1 {
                font-size: 1.1rem;
            }
            .search-create-section {
                flex-direction: column;
                padding: 0.75rem;
            }
            .search-box input {
                padding: 0.6rem 1rem 0.6rem 2.2rem;
                font-size: 0.9rem;
            }
            .btn-create {
                width: 100%;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            .table-container {
                overflow-x: auto;
            }
            .custom-table {
                min-width: 500px;
            }
            .custom-table thead th,
            .custom-table tbody td {
                padding: 0.5rem 0.3rem;
                font-size: 0.8rem;
            }
            .btn-action {
                width: 28px;
                height: 28px;
                font-size: 0.8rem;
            }
            .pagination-container {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
        }

        /* Très petits écrans (moins de 320px) */
        @media (max-width: 319px) {
            body {
                padding: 5px;
            }
            .header-section {
                padding: 0.6rem;
            }
            .header-section h1 {
                font-size: 1rem;
            }
            .search-create-section {
                padding: 0.6rem;
            }
            .table-container {
                overflow-x: auto;
            }
            .custom-table {
                min-width: 480px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header -->
        <div class="header-section">
            <img src="{{ asset('img/alshifa.png') }}" alt="Al Shifa Logo" class="header-logo">
            <h1><i class="fas fa-users me-2"></i>Gestion des utilisateurs</h1>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Déconnexion
                </button>
            </form>
        </div>

        <!-- Search and Create -->
        <div class="search-create-section">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Rechercher un utilisateur...">
            </div>
            <button class="btn-create" data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="fas fa-plus me-2"></i>Créer un utilisateur
            </button>
            <button class="btn-create" href='#'>
                <i class="fas fa-calendar-check me-2"></i>Booking
            </button>
        </div>

        <!-- Messages d'alerte -->
        <div id="alertContainer"></div>

        <!-- Table -->
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>NOM COMPLET</th>
                        <th>EMAIL</th>
                        <th>Rôle</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->roles->count() > 0)
                                @foreach($user->roles as $role)
                                    <span class="badge-role badge-{{ $role->name }}">
                                        {{ ucfirst($role->name) }}
                                    </span>
                                @endforeach
                            @else
                                <span class="badge-role badge-user">
                                    Aucun rôle
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-reset"
                                        title="Réinitialiser le mot de passe"
                                        data-bs-toggle="modal"
                                        data-bs-target="#resetPasswordModal"
                                        data-user-id="{{ $user->id }}"
                                        data-user-email="{{ $user->email }}">
                                    <i class="fas fa-key"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun utilisateur trouvé</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination-container">
                <div class="pagination-info">
                    Affichage de {{ $users->firstItem() ?? 0 }} à {{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} utilisateurs
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-section">
            Tous droits sont réservés au concepteur DSI:DEV/DBA
        </div>
    </div>

    <!-- Modal Cr�er Utilisateur -->
    <div class="modal fade" id="createUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>Créer un nouvel utilisateur
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createUserForm">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="password_temp" class="form-label">Mot de passe temporaire (min. 4 caractères)</label>
                            <input type="text" class="form-control" id="password_temp" name="password_temp" required minlength="4">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role[]" multiple>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Maintenez Ctrl pour sélectionner plusieurs rôles</small>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Créer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Réinitialiser Mot de Passe -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-key me-2"></i>Réinitialiser le mot de passe
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="resetPasswordForm">
                        @csrf
                        <input type="hidden" id="reset_user_id" name="user_id">

                        <div class="mb-3">
                            <label for="reset_email" class="form-label">Email de l'utilisateur</label>
                            <input type="email" class="form-control" id="reset_email" name="email" readonly>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe (min. 4 caractères)</label>
                            <input type="text" class="form-control" id="new_password" name="password" required minlength="4">
                            <div class="invalid-feedback"></div>
                            <small class="text-muted">L'utilisateur devra changer ce mot de passe à sa prochaine connexion</small>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // CSRF Token pour les requ�tes AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Fonction pour afficher les alertes
        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-dismissible fade show`;
            alert.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            alertContainer.appendChild(alert);

            setTimeout(() => {
                alert.remove();
            }, 5000);
        }

        // Recherche d'utilisateurs
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTableBody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Cr�ation d'utilisateur
        document.getElementById('createUserForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                password_temp: formData.get('password_temp'),
                role: formData.getAll('role[]')
            };

            try {
                const response = await fetch('{{ route("admin.users.create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    bootstrap.Modal.getInstance(document.getElementById('createUserModal')).hide();
                    this.reset();

                    // Recharger la page apr�s 1 seconde
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    // Afficher les erreurs de validation
                    if (result.errors) {
                        Object.keys(result.errors).forEach(key => {
                            const input = document.getElementById(key);
                            if (input) {
                                input.classList.add('is-invalid');
                                input.nextElementSibling.textContent = result.errors[key][0];
                            }
                        });
                    }
                    showAlert(result.message, 'danger');
                }
            } catch (error) {
                showAlert('Une erreur est survenue lors de la création de l\'utilisateur.', 'danger');
                console.error('Error:', error);
            }
        });

        // Gestionnaire pour l'ouverture du modal de réinitialisation
        const resetPasswordModal = document.getElementById('resetPasswordModal');
        resetPasswordModal.addEventListener('show.bs.modal', function(event) {
            // Bouton qui a déclenché le modal
            const button = event.relatedTarget;

            // Extraire les informations des attributs data-*
            const userId = button.getAttribute('data-user-id');
            const userEmail = button.getAttribute('data-user-email');

            // Remplir les champs du formulaire
            document.getElementById('reset_user_id').value = userId;
            document.getElementById('reset_email').value = userEmail;
            document.getElementById('new_password').value = '';
        });

        // Réinitialisation du mot de passe
        document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {
                email: formData.get('email'),
                password: formData.get('password')
            };

            try {
                const response = await fetch('{{ route("admin.users.resetPassword") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.status === 'success' || result.success) {
                    showAlert('Mot de passe réinitialisé avec succès', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal')).hide();
                    this.reset();

                    // Recharger la page après 1 seconde
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    // Afficher les erreurs de validation
                    if (result.errors) {
                        Object.keys(result.errors).forEach(key => {
                            const fieldName = key === 'password' ? 'new_password' : key;
                            const input = document.getElementById(fieldName) || document.getElementById('reset_' + key);
                            if (input) {
                                input.classList.add('is-invalid');
                                const feedback = input.nextElementSibling;
                                if (feedback && feedback.classList.contains('invalid-feedback')) {
                                    feedback.textContent = result.errors[key][0];
                                }
                            }
                        });
                    }
                    showAlert(result.message || 'Erreur lors de la réinitialisation du mot de passe', 'danger');
                }
            } catch (error) {
                showAlert('Une erreur est survenue lors de la réinitialisation du mot de passe.', 'danger');
                console.error('Error:', error);
            }
        });

        // Nettoyer les erreurs de validation au focus
        document.querySelectorAll('.form-control, .form-select').forEach(input => {
            input.addEventListener('focus', function() {
                this.classList.remove('is-invalid');
            });
        });
    </script>
</body>
</html>
