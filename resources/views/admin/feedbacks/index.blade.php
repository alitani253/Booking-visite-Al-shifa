@extends('admin.layout')

@section('title', 'Avis des Visiteurs')

@section('content')
<div class="space-y-4 md:space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6">
        <!-- Total Feedbacks -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="p-2 md:p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 md:w-8 md:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-500 text-xs md:text-sm font-medium mb-1">Total Avis</h3>
            <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $totalFeedbacks }}</p>
        </div>

        <!-- Satisfaction Rate -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="p-2 md:p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 md:w-8 md:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-500 text-xs md:text-sm font-medium mb-1">Taux de Satisfaction</h3>
            <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $satisfactionRate }}%</p>
        </div>

        <!-- Average Rating -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="p-2 md:p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 md:w-8 md:h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-500 text-xs md:text-sm font-medium mb-1">Note Moyenne</h3>
            <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $avgQ1 }} / 5</p>
        </div>

        <!-- Recommendation Rate -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <div class="p-2 md:p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 md:w-8 md:h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-500 text-xs md:text-sm font-medium mb-1">Taux de Recommandation</h3>
            <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $recommendationRate }}%</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 md:gap-6">
        <!-- Overall Experience Chart -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-3 md:mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
                Expérience Globale
            </h3>
            <div class="h-48 md:h-64 lg:h-72">
                <canvas id="q1Chart"></canvas>
            </div>
        </div>

        <!-- Staff Quality Chart -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-3 md:mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Qualité de l'Accueil
            </h3>
            <div class="h-48 md:h-64 lg:h-72">
                <canvas id="q2Chart"></canvas>
            </div>
        </div>

        <!-- Recommendation Chart -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-3 md:mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
                Recommandation
            </h3>
            <div class="h-48 md:h-64 lg:h-72">
                <canvas id="q4Chart"></canvas>
            </div>
        </div>

        <!-- Cleanliness Chart -->
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-3 md:mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 md:w-5 md:h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Propreté et Installations
            </h3>
            <div class="h-48 md:h-64 lg:h-72">
                <canvas id="q3Chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Feedbacks Table -->
    <div class="bg-white rounded-lg md:rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200">
            <h2 class="text-lg md:text-xl font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Liste des Avis
            </h2>
        </div>

        @if($feedbacks->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-full" id="feedbacksTable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Date</th>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Visiteur</th>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Expérience</th>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Accueil</th>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Propreté</th>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Recommande</th>
                            <th class="px-3 md:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Commentaires</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($feedbacks as $feedback)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 md:px-6 py-3 md:py-4 whitespace-nowrap text-xs md:text-sm text-gray-900">
                                <span class="hidden md:inline">{{ $feedback->created_at->format('d/m/Y H:i') }}</span>
                                <span class="md:hidden">{{ $feedback->created_at->format('d/m/y') }}</span>
                            </td>
                            <td class="px-3 md:px-6 py-3 md:py-4">
                                <div class="text-xs md:text-sm font-medium text-gray-900 truncate max-w-[150px] md:max-w-none">{{ $feedback->booking->visitor_name }}</div>
                                <div class="text-xs text-gray-500 truncate max-w-[150px] md:max-w-none hidden md:block">{{ $feedback->booking->visitor_email }}</div>
                            </td>
                            <td class="px-3 md:px-6 py-3 md:py-4 whitespace-nowrap">
                                <span class="px-1.5 md:px-2 py-0.5 md:py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $feedback->q1 >= 4 ? 'bg-green-100 text-green-800' : ($feedback->q1 >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    <span class="hidden md:inline">{{ $feedback->q1 }} / 5</span>
                                    <span class="md:hidden">{{ $feedback->q1 }}</span>
                                    <span class="hidden lg:inline">@for($i = 1; $i <= $feedback->q1; $i++)⭐@endfor</span>
                                </span>
                            </td>
                            <td class="px-3 md:px-6 py-3 md:py-4 whitespace-nowrap">
                                <span class="px-1.5 md:px-2 py-0.5 md:py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $feedback->q2 >= 4 ? 'bg-green-100 text-green-800' : ($feedback->q2 >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    <span class="hidden md:inline">{{ $feedback->q2 }} / 5</span>
                                    <span class="md:hidden">{{ $feedback->q2 }}</span>
                                    <span class="hidden lg:inline">@for($i = 1; $i <= $feedback->q2; $i++)⭐@endfor</span>
                                </span>
                            </td>
                            <td class="px-3 md:px-6 py-3 md:py-4 text-xs md:text-sm text-gray-500">
                                <span class="hidden md:inline">{{ Str::limit($feedback->q3, 20) }}</span>
                                <span class="md:hidden">{{ Str::limit($feedback->q3, 10) }}</span>
                            </td>
                            <td class="px-3 md:px-6 py-3 md:py-4 whitespace-nowrap">
                                @if($feedback->q4 === 'Oui')
                                    <span class="px-1.5 md:px-2 py-0.5 md:py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <span class="hidden md:inline">✓ Oui</span>
                                        <span class="md:hidden">✓</span>
                                    </span>
                                @else
                                    <span class="px-1.5 md:px-2 py-0.5 md:py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        <span class="hidden md:inline">✗ Non</span>
                                        <span class="md:hidden">✗</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 md:px-6 py-3 md:py-4 whitespace-nowrap text-xs md:text-sm">
                                @if($feedback->comments)
                                    <button onclick="showComments{{ $feedback->id }}()" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Voir
                                    </button>

                                    <!-- Modal -->
                                    <div id="modal{{ $feedback->id }}" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 p-4" onclick="hideComments{{ $feedback->id }}()">
                                        <div class="relative top-4 md:top-20 mx-auto p-4 md:p-5 border w-full max-w-lg md:max-w-xl lg:w-1/2 shadow-lg rounded-md bg-white" onclick="event.stopPropagation()">
                                            <div class="mt-2 md:mt-3">
                                                <div class="flex items-center justify-between mb-3 md:mb-4">
                                                    <h3 class="text-base md:text-lg font-bold text-gray-900">Commentaires</h3>
                                                    <button onclick="hideComments{{ $feedback->id }}()" class="text-gray-400 hover:text-gray-600">
                                                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                <div class="mt-2 px-3 md:px-4 py-2 md:py-3 bg-gray-50 rounded">
                                                    <p class="text-xs md:text-sm text-gray-700 mb-2"><strong>Visiteur:</strong> {{ $feedback->booking->visitor_name }}</p>
                                                    <p class="text-xs md:text-sm text-gray-700 mb-2 md:mb-3"><strong>Date:</strong> {{ $feedback->created_at->format('d/m/Y H:i') }}</p>
                                                    <hr class="my-2 md:my-3">
                                                    <p class="text-xs md:text-sm text-gray-900 break-words">{{ $feedback->comments }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        function showComments{{ $feedback->id }}() {
                                            document.getElementById('modal{{ $feedback->id }}').classList.remove('hidden');
                                            document.body.style.overflow = 'hidden';
                                        }
                                        function hideComments{{ $feedback->id }}() {
                                            document.getElementById('modal{{ $feedback->id }}').classList.add('hidden');
                                            document.body.style.overflow = 'auto';
                                        }
                                    </script>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 md:p-12 text-center">
                <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-400 mb-3 md:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <p class="text-gray-500 text-base md:text-lg">Aucun avis pour le moment</p>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Q1 Chart - Overall Experience
const q1Ctx = document.getElementById('q1Chart').getContext('2d');
new Chart(q1Ctx, {
    type: 'doughnut',
    data: {
        labels: ['😞 Très insatisfait', '😐 Insatisfait', '🙂 Neutre', '😊 Satisfait', '😍 Très satisfait'],
        datasets: [{
            data: [
                {{ $q1Distribution[1] }},
                {{ $q1Distribution[2] }},
                {{ $q1Distribution[3] }},
                {{ $q1Distribution[4] }},
                {{ $q1Distribution[5] }}
            ],
            backgroundColor: [
                '#ef4444',
                '#f97316',
                '#eab308',
                '#22c55e',
                '#10b981'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Q2 Chart - Staff Quality
const q2Ctx = document.getElementById('q2Chart').getContext('2d');
new Chart(q2Ctx, {
    type: 'bar',
    data: {
        labels: ['1 ⭐', '2 ⭐⭐', '3 ⭐⭐⭐', '4 ⭐⭐⭐⭐', '5 ⭐⭐⭐⭐⭐'],
        datasets: [{
            label: 'Nombre d\'avis',
            data: [
                {{ $q2Distribution[1] }},
                {{ $q2Distribution[2] }},
                {{ $q2Distribution[3] }},
                {{ $q2Distribution[4] }},
                {{ $q2Distribution[5] }}
            ],
            backgroundColor: [
                '#ef4444',
                '#f97316',
                '#eab308',
                '#22c55e',
                '#10b981'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Q4 Chart - Recommendation
const q4Ctx = document.getElementById('q4Chart').getContext('2d');
const q4Data = @json($q4Distribution);
new Chart(q4Ctx, {
    type: 'pie',
    data: {
        labels: Object.keys(q4Data),
        datasets: [{
            data: Object.values(q4Data),
            backgroundColor: [
                '#22c55e',
                '#ef4444',
                '#eab308',
                '#06b6d4'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Q3 Chart - Cleanliness
const q3Ctx = document.getElementById('q3Chart').getContext('2d');
const q3Data = @json($q3Distribution);
new Chart(q3Ctx, {
    type: 'bar',
    data: {
        labels: Object.keys(q3Data).map(key => key.length > 25 ? key.substring(0, 25) + '...' : key),
        datasets: [{
            label: 'Nombre d\'avis',
            data: Object.values(q3Data),
            backgroundColor: '#06b6d4'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>
@endsection
