@extends('admin.layout')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div x-data="userManagement()" class="p-4 md:p-6 lg:p-8">
    <!-- Header -->
    <div class="mb-6 md:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800">Gestion des Utilisateurs</h1>
                <p class="text-sm md:text-base text-gray-600 mt-1">Gérer les comptes administrateurs</p>
            </div>
            <button @click="openCreateModal()" class="bg-gradient-to-r from-amber-700 to-amber-900 text-white px-4 md:px-6 py-2 md:py-3 rounded-lg hover:from-amber-800 hover:to-amber-950 transition-all shadow-lg hover:shadow-xl text-sm md:text-base font-medium">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Créer un utilisateur
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <div x-show="message.show" x-transition class="mb-6 p-4 rounded-lg" :class="message.type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
        <div class="flex items-center justify-between">
            <span x-text="message.text" class="text-sm md:text-base"></span>
            <button @click="message.show = false" class="text-xl font-bold">&times;</button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-amber-700 to-amber-900 text-white">
                    <tr>
                        <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs md:text-sm font-semibold uppercase tracking-wider">Utilisateur</th>
                        <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs md:text-sm font-semibold uppercase tracking-wider hidden md:table-cell">Email</th>
                        <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs md:text-sm font-semibold uppercase tracking-wider">Rôle</th>
                        <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs md:text-sm font-semibold uppercase tracking-wider hidden sm:table-cell">Statut</th>
                        <th class="px-4 md:px-6 py-3 md:py-4 text-center text-xs md:text-sm font-semibold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <template x-for="user in users" :key="user.id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- User Info -->
                            <td class="px-4 md:px-6 py-3 md:py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-gradient-to-br from-amber-400 to-amber-700 flex items-center justify-center text-white font-bold text-sm md:text-lg shadow-md">
                                        <span x-text="getInitials(user.name)"></span>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-800 text-sm md:text-base" x-text="user.name"></div>
                                        <div class="text-xs md:text-sm text-gray-500 md:hidden" x-text="user.email"></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email (hidden on mobile) -->
                            <td class="px-4 md:px-6 py-3 md:py-4 hidden md:table-cell">
                                <span class="text-sm text-gray-600" x-text="user.email"></span>
                            </td>

                            <!-- Role -->
                            <td class="px-4 md:px-6 py-3 md:py-4">
                                <span x-show="user.role === 'superadmin'" class="px-2 md:px-3 py-1 text-xs md:text-sm font-semibold rounded-full bg-purple-100 text-purple-800">
                                    Super Admin
                                </span>
                                <span x-show="user.role === 'admin'" class="px-2 md:px-3 py-1 text-xs md:text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Admin
                                </span>
                            </td>

                            <!-- Status (hidden on small screens) -->
                            <td class="px-4 md:px-6 py-3 md:py-4 hidden sm:table-cell">
                                <span x-show="user.is_active" class="px-2 md:px-3 py-1 text-xs md:text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    Actif
                                </span>
                                <span x-show="!user.is_active" class="px-2 md:px-3 py-1 text-xs md:text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                    Inactif
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 md:px-6 py-3 md:py-4">
                                <div class="flex items-center justify-center gap-1 md:gap-2">
                                    <!-- Reset Password -->
                                    <button @click="openResetPasswordModal(user)" class="p-1.5 md:p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Réinitialiser le mot de passe">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                        </svg>
                                    </button>

                                    <!-- Toggle Active -->
                                    <button @click="toggleActive(user)" :disabled="user.id === currentUserId" class="p-1.5 md:p-2 rounded-lg transition-colors" :class="user.id === currentUserId ? 'text-gray-300 cursor-not-allowed' : (user.is_active ? 'text-orange-600 hover:bg-orange-50' : 'text-green-600 hover:bg-green-50')" :title="user.is_active ? 'Désactiver' : 'Activer'">
                                        <svg x-show="user.is_active" class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                        </svg>
                                        <svg x-show="!user.is_active" class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </button>

                                    <!-- Delete -->
                                    <button @click="confirmDelete(user)" :disabled="user.id === currentUserId" class="p-1.5 md:p-2 rounded-lg transition-colors" :class="user.id === currentUserId ? 'text-gray-300 cursor-not-allowed' : 'text-red-600 hover:bg-red-50'" title="Supprimer">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div x-show="users.length === 0" class="p-8 md:p-12 text-center text-gray-500">
            <svg class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <p class="text-base md:text-lg">Aucun utilisateur trouvé</p>
        </div>
    </div>

    <!-- Create User Modal -->
    <div x-show="modals.create" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
        <div class="fixed inset-0 transition-opacity" @click="modals.create = false" style="backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); background-color: rgba(0, 0, 0, 0.3);"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 z-10">
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-6">Créer un nouvel utilisateur</h3>

                <form @submit.prevent="createUser()">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                            <input type="text" x-model="createForm.name" required class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm md:text-base" placeholder="Ex: Ahmed Hassan">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" x-model="createForm.email" required class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm md:text-base" placeholder="Ex: ahmed@alshifa.dj">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                            <input type="password" x-model="createForm.password" required minlength="8" class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm md:text-base" placeholder="Min. 8 caractères">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
                            <select x-model="createForm.role" required class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm md:text-base">
                                <option value="admin">Admin</option>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="modals.create = false" class="flex-1 px-4 py-2 md:py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors text-sm md:text-base font-medium">
                            Annuler
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 md:py-3 bg-gradient-to-r from-amber-700 to-amber-900 text-white rounded-lg hover:from-amber-800 hover:to-amber-950 transition-all shadow-lg text-sm md:text-base font-medium">
                            Créer
                        </button>
                    </div>
                </form>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div x-show="modals.resetPassword" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
        <div class="fixed inset-0 transition-opacity" @click="modals.resetPassword = false" style="backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); background-color: rgba(0, 0, 0, 0.3);"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 z-10">
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-6">Réinitialiser le mot de passe</h3>

                <p class="text-sm md:text-base text-gray-600 mb-4">
                    Réinitialiser le mot de passe pour <strong x-text="resetPasswordForm.userName"></strong>
                </p>

                <form @submit.prevent="resetPassword()">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe</label>
                        <input type="password" x-model="resetPasswordForm.password" required minlength="8" class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm md:text-base" placeholder="Min. 8 caractères">
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="modals.resetPassword = false" class="flex-1 px-4 py-2 md:py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors text-sm md:text-base font-medium">
                            Annuler
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 md:py-3 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg hover:from-blue-700 hover:to-blue-900 transition-all shadow-lg text-sm md:text-base font-medium">
                            Réinitialiser
                        </button>
                    </div>
                </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="modals.delete" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
        <div class="fixed inset-0 transition-opacity" @click="modals.delete = false" style="backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); background-color: rgba(0, 0, 0, 0.3);"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 z-10">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900">Confirmer la suppression</h3>
                </div>

                <p class="text-sm md:text-base text-gray-600 mb-6">
                    Êtes-vous sûr de vouloir supprimer <strong x-text="deleteForm.userName"></strong> ? Cette action est irréversible.
                </p>

                <div class="flex gap-3">
                    <button type="button" @click="modals.delete = false" class="flex-1 px-4 py-2 md:py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors text-sm md:text-base font-medium">
                        Annuler
                    </button>
                    <button @click="deleteUser()" class="flex-1 px-4 py-2 md:py-3 bg-gradient-to-r from-red-600 to-red-800 text-white rounded-lg hover:from-red-700 hover:to-red-900 transition-all shadow-lg text-sm md:text-base font-medium">
                        Supprimer
                    </button>
                </div>
        </div>
    </div>
</div>

<script>
function userManagement() {
    return {
        users: [],
        currentUserId: {{ session('admin_user_id') }},
        message: {
            show: false,
            type: 'success',
            text: ''
        },
        modals: {
            create: false,
            resetPassword: false,
            delete: false
        },
        createForm: {
            name: '',
            email: '',
            password: '',
            role: 'admin'
        },
        resetPasswordForm: {
            userId: null,
            userName: '',
            password: ''
        },
        deleteForm: {
            userId: null,
            userName: ''
        },

        init() {
            this.loadUsers();
        },

        async loadUsers() {
            try {
                const response = await fetch('/admin/users', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                this.users = data.users;
            } catch (error) {
                console.error('Error loading users:', error);
                this.showMessage('Erreur lors du chargement des utilisateurs', 'error');
            }
        },

        getInitials(name) {
            return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
        },

        openCreateModal() {
            this.createForm = {
                name: '',
                email: '',
                password: '',
                role: 'admin'
            };
            this.modals.create = true;
        },

        async createUser() {
            try {
                const response = await fetch('/admin/users', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.createForm)
                });

                const data = await response.json();

                if (response.ok) {
                    this.modals.create = false;
                    this.showMessage('Utilisateur créé avec succès', 'success');
                    this.loadUsers();
                } else {
                    this.showMessage(data.message || 'Erreur lors de la création', 'error');
                }
            } catch (error) {
                this.showMessage('Erreur lors de la création', 'error');
            }
        },

        openResetPasswordModal(user) {
            this.resetPasswordForm = {
                userId: user.id,
                userName: user.name,
                password: ''
            };
            this.modals.resetPassword = true;
        },

        async resetPassword() {
            try {
                const response = await fetch(`/admin/users/${this.resetPasswordForm.userId}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ password: this.resetPasswordForm.password })
                });

                const data = await response.json();

                if (response.ok) {
                    this.modals.resetPassword = false;
                    this.showMessage('Mot de passe réinitialisé avec succès', 'success');
                } else {
                    this.showMessage(data.message || 'Erreur lors de la réinitialisation', 'error');
                }
            } catch (error) {
                this.showMessage('Erreur lors de la réinitialisation', 'error');
            }
        },

        async toggleActive(user) {
            if (user.id === this.currentUserId) return;

            try {
                const response = await fetch(`/admin/users/${user.id}/toggle-active`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    this.showMessage(data.message, 'success');
                    this.loadUsers();
                } else {
                    this.showMessage(data.message || 'Erreur lors de la modification', 'error');
                }
            } catch (error) {
                this.showMessage('Erreur lors de la modification', 'error');
            }
        },

        confirmDelete(user) {
            if (user.id === this.currentUserId) return;

            this.deleteForm = {
                userId: user.id,
                userName: user.name
            };
            this.modals.delete = true;
        },

        async deleteUser() {
            try {
                const response = await fetch(`/admin/users/${this.deleteForm.userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    this.modals.delete = false;
                    this.showMessage('Utilisateur supprimé avec succès', 'success');
                    this.loadUsers();
                } else {
                    this.showMessage(data.message || 'Erreur lors de la suppression', 'error');
                }
            } catch (error) {
                this.showMessage('Erreur lors de la suppression', 'error');
            }
        },

        showMessage(text, type = 'success') {
            this.message = { show: true, text, type };
            setTimeout(() => {
                this.message.show = false;
            }, 5000);
        }
    }
}
</script>
@endsection
