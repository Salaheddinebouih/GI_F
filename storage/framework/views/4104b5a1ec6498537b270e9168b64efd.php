<?php if (isset($component)) { $__componentOriginalb525200bfa976483b4eaa0b7685c6e24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-widgets::components.widget','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-widgets::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="bg-white dark:from-gray-800 dark:to-gray-900 rounded-xl shadow-2xl border-2 border-blue-200 dark:border-gray-700 overflow-hidden" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(249, 250, 251, 0.98));">
        <!-- Header avec icône -->
        <div class="bg-gradient-to-r from-blue-500 via-blue-600 to-orange-500 p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-white/30 backdrop-blur-sm rounded-full p-3 shadow-lg">
                        <svg class="w-8 h-8 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white drop-shadow-md">Contacts en attente</h2>
                        <p class="text-blue-50 text-sm mt-1 font-medium">Nouveaux messages clients</p>
                    </div>
                </div>
                <div class="bg-white rounded-full px-5 py-2 shadow-xl">
                    <span class="text-3xl font-extrabold text-orange-600"><?php echo e($this->getUnreadCount()); ?></span>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="p-6 space-y-6">
            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Carte Non lus -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all border-2 border-orange-200 dark:border-gray-700 hover:border-orange-400 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-700 dark:text-gray-400 uppercase tracking-wide">Messages non lus</p>
                            <p class="text-5xl font-extrabold text-orange-600 dark:text-orange-500 mt-2"><?php echo e($this->getUnreadCount()); ?></p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 font-medium">En attente de traitement</p>
                        </div>
                        <div class="bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl p-4 shadow-2xl">
                            <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Carte Aujourd'hui -->
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all border-2 border-blue-200 dark:border-gray-700 hover:border-blue-400 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-700 dark:text-gray-400 uppercase tracking-wide">Reçus aujourd'hui</p>
                            <p class="text-5xl font-extrabold text-blue-600 dark:text-blue-500 mt-2"><?php echo e($this->getTodayCount()); ?></p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 font-medium">Nouveaux ce jour</p>
                        </div>
                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl p-4 shadow-2xl">
                            <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message d'alerte -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->getTodayCount() > 0): ?>
            <div class="bg-orange-50 dark:bg-orange-900/20 border-l-4 border-orange-600 p-5 rounded-r-xl shadow-md">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-orange-600 dark:text-orange-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-sm text-gray-800 dark:text-orange-200 font-medium">
                        <span class="font-bold text-orange-700"><?php echo e($this->getTodayCount()); ?></span> nouveau(x) message(s) aujourd'hui. Répondez rapidement pour maintenir un excellent service client !
                    </p>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Boutons d'action -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a 
                    href="<?php echo e(route('filament.admin.resources.contacts.index')); ?>"
                    class="flex-1 inline-flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-500 via-blue-600 to-orange-500 hover:from-blue-600 hover:via-blue-700 hover:to-orange-600 text-white text-base font-bold rounded-xl shadow-xl hover:shadow-2xl transition-all duration-200 transform hover:-translate-y-1"
                >
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Consulter les contacts
                </a>
                
                <button 
                    wire:click="markAllAsRead"
                    class="flex-1 inline-flex items-center justify-center px-6 py-4 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 text-base font-bold rounded-xl border-3 border-gray-400 dark:border-gray-600 hover:border-gray-600 dark:hover:border-gray-500 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1"
                >
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Marquer comme lus
                </button>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $attributes = $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $component = $__componentOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php /**PATH C:\Users\PC\Documents\SALAHee\resources\views/filament/widgets/unread-contacts-alert.blade.php ENDPATH**/ ?>