<x-filament-widgets::widget>
    @php
        $status = $this->getUserStatus();
    @endphp
    
    <x-filament::section>
        <div class="flex items-center justify-between p-4">
            <div class="flex items-center space-x-4">
                <!-- Avatar ou icône utilisateur -->
                <div class="flex-shrink-0">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>

                <!-- Informations utilisateur -->
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ $status['name'] }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $status['email'] }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                        Dernière connexion : {{ $status['last_login'] }}
                    </p>
                </div>
            </div>

            <!-- Badge de statut -->
            <div class="flex-shrink-0">
                @if($status['is_active'])
                    <div class="inline-flex items-center px-4 py-2 bg-success-50 dark:bg-success-900/20 rounded-lg border border-success-200 dark:border-success-800">
                        <div class="w-3 h-3 bg-success-500 rounded-full mr-2 animate-pulse"></div>
                        <span class="text-sm font-medium text-success-700 dark:text-success-400">
                            Actif
                        </span>
                    </div>
                @else
                    <div class="inline-flex items-center px-4 py-2 bg-gray-50 dark:bg-gray-900/20 rounded-lg border border-gray-200 dark:border-gray-800">
                        <div class="w-3 h-3 bg-gray-400 rounded-full mr-2"></div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-400">
                            Inactif
                        </span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Statistiques supplémentaires (optionnel) -->
        <div class="border-t border-gray-200 dark:border-gray-700 mt-4 pt-4 grid grid-cols-3 gap-4">
            <div class="text-center">
                <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                    {{ \App\Models\Contact::where('is_read', false)->count() }}
                </p>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Contacts non lus</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ \App\Models\Page::count() }}
                </p>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Pages gérées</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                    {{ \App\Models\User::count() }}
                </p>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Utilisateurs</p>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
