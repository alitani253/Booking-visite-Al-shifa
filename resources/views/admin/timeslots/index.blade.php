@extends('admin.layout')

@section('title', 'Gestion des créneaux horaires')

@section('content')
<div class="space-y-6" x-data="timeslotManager()">
    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="GET" action="{{ route('admin.timeslots.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Date Filter -->
            <div>
                <label for="filter_date" class="block text-sm font-medium text-gray-700 mb-2">Filtrer par date</label>
                <input
                    type="date"
                    id="filter_date"
                    name="date"
                    value="{{ request('date') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <!-- Day Filter -->
            <div>
                <label for="day_of_week" class="block text-sm font-medium text-gray-700 mb-2">Jour de la semaine</label>
                <select
                    id="day_of_week"
                    name="day_of_week"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">Tous</option>
                    <option value="1" {{ request('day_of_week') == '1' ? 'selected' : '' }}>Lundi</option>
                    <option value="2" {{ request('day_of_week') == '2' ? 'selected' : '' }}>Mardi</option>
                    <option value="3" {{ request('day_of_week') == '3' ? 'selected' : '' }}>Mercredi</option>
                    <option value="4" {{ request('day_of_week') == '4' ? 'selected' : '' }}>Jeudi</option>
                    <option value="5" {{ request('day_of_week') == '5' ? 'selected' : '' }}>Vendredi</option>
                    <option value="6" {{ request('day_of_week') == '6' ? 'selected' : '' }}>Samedi</option>
                    <option value="7" {{ request('day_of_week') == '7' ? 'selected' : '' }}>Dimanche</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Time Slots Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Liste des créneaux horaires ({{ $timeSlots->total() }})</h2>
        </div>

        @if($timeSlots->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Places</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Réservations</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($timeSlots as $slot)
                            <tr class="hover:bg-gray-50 transition-colors" x-data="{ editing: false, editData: { start_date: '{{ $slot->start_date->format('Y-m-d') }}', end_date: '{{ $slot->end_date->format('Y-m-d') }}', start_time: '{{ substr($slot->start_time, 0, 5) }}', end_time: '{{ substr($slot->end_time, 0, 5) }}', max_visitors: {{ $slot->max_visitors }}, excluded_days: {{ json_encode($slot->excluded_days ?? []) }} } }">
                                <!-- Vue normale -->
                                <template x-if="!editing">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            @if($slot->start_date->eq($slot->end_date))
                                                {{ $slot->start_date->format('d/m/Y') }}
                                            @else
                                                {{ $slot->start_date->format('d/m/Y') }} - {{ $slot->end_date->format('d/m/Y') }}
                                            @endif
                                        </div>
                                        @if(!$slot->start_date->eq($slot->end_date))
                                            <div class="text-xs text-gray-500">Période récurrente</div>
                                        @endif
                                    </td>
                                </template>
                                <!-- Vue édition -->
                                <template x-if="editing">
                                    <td class="px-6 py-4">
                                        <div class="space-y-2">
                                            <input type="date" x-model="editData.start_date" class="w-full px-2 py-1 text-sm border border-gray-300 rounded">
                                            <input type="date" x-model="editData.end_date" class="w-full px-2 py-1 text-sm border border-gray-300 rounded">
                                        </div>
                                    </td>
                                </template>

                                <!-- Vue normale jours -->
                                <template x-if="!editing">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">
                                            @if($slot->excluded_days && count($slot->excluded_days) > 0)
                                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">
                                                    Sauf:
                                                    @foreach($slot->excluded_days as $day)
                                                        {{ ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'][$day] }}
                                                    @endforeach
                                                </span>
                                            @else
                                                Tous les jours
                                            @endif
                                        </div>
                                    </td>
                                </template>
                                <!-- Vue édition jours -->
                                <template x-if="editing">
                                    <td class="px-6 py-4">
                                        <div class="text-xs text-gray-700 mb-2">Jours exclus :</div>
                                        <div class="flex flex-wrap gap-1">
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="0" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Dim
                                            </label>
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="1" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Lun
                                            </label>
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="2" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Mar
                                            </label>
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="3" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Mer
                                            </label>
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="4" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Jeu
                                            </label>
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="5" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Ven
                                            </label>
                                            <label class="inline-flex items-center text-xs">
                                                <input type="checkbox" value="6" x-model="editData.excluded_days" class="rounded text-blue-600 mr-1">
                                                Sam
                                            </label>
                                        </div>
                                    </td>
                                </template>

                                <!-- Vue normale horaire -->
                                <template x-if="!editing">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $slot->slot_duration }}min/visite</div>
                                    </td>
                                </template>
                                <!-- Vue édition horaire -->
                                <template x-if="editing">
                                    <td class="px-6 py-4">
                                        <div class="space-y-2">
                                            <input type="time" x-model="editData.start_time" class="w-full px-2 py-1 text-sm border border-gray-300 rounded">
                                            <input type="time" x-model="editData.end_time" class="w-full px-2 py-1 text-sm border border-gray-300 rounded">
                                        </div>
                                    </td>
                                </template>

                                <!-- Vue normale places -->
                                <template x-if="!editing">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $slot->max_visitors }} places/jour</div>
                                    </td>
                                </template>
                                <!-- Vue édition places -->
                                <template x-if="editing">
                                    <td class="px-6 py-4">
                                        <input type="number" x-model="editData.max_visitors" min="1" max="100" class="w-full px-2 py-1 text-sm border border-gray-300 rounded">
                                    </td>
                                </template>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        @php
                                            // Compter toutes les réservations pour cette période
                                            $bookedCount = $slot->bookings()
                                                ->whereIn('status', ['pending', 'validated', 'completed', 'no_show'])
                                                ->count();
                                            $percentage = $slot->max_visitors > 0 ? min(100, ($bookedCount / $slot->max_visitors) * 100) : 0;
                                        @endphp
                                        <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[100px]">
                                            <div class="h-2 rounded-full {{ $percentage >= 80 ? 'bg-red-500' : ($percentage >= 50 ? 'bg-orange-500' : 'bg-green-500') }}" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600">{{ $bookedCount }} total</span>
                                    </div>
                                </td>

                                <!-- Actions normale -->
                                <template x-if="!editing">
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <button
                                            @click="editing = true"
                                            class="text-green-600 hover:text-green-900"
                                        >
                                            Éditer
                                        </button>
                                        <button
                                            @click="$dispatch('toggle-status', { id: {{ $slot->id }}, active: {{ $slot->is_active ? 'false' : 'true' }} })"
                                            class="text-blue-600 hover:text-blue-900"
                                        >
                                            {{ $slot->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                        <form method="POST" action="{{ route('admin.timeslots.destroy', $slot) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce créneau ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </template>
                                <!-- Actions édition -->
                                <template x-if="editing">
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <button
                                            @click="saveSlot({{ $slot->id }}, editData)"
                                            class="text-green-600 hover:text-green-900"
                                        >
                                            Sauvegarder
                                        </button>
                                        <button
                                            @click="editing = false"
                                            class="text-gray-600 hover:text-gray-900"
                                        >
                                            Annuler
                                        </button>
                                    </td>
                                </template>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $timeSlots->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-gray-500 text-lg">Aucun créneau horaire trouvé</p>
            </div>
        @endif
    </div>
</div>

<script>
function timeslotManager() {
    return {
        async saveSlot(slotId, editData) {
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch(`/admin/timeslots/${slotId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(editData)
                });

                if (response.ok) {
                    alert('Créneau mis à jour avec succès');
                    window.location.reload();
                } else {
                    const errorData = await response.json();
                    alert('Erreur lors de la mise à jour: ' + (errorData.message || 'Erreur inconnue'));
                }
            } catch (error) {
                console.error('Error updating slot:', error);
                alert('Erreur lors de la mise à jour du créneau');
            }
        }
    }
}
</script>
@endsection