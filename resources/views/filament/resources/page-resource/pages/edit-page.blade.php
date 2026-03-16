@php
    $disableHtml5Validation = true;
@endphp

<x-filament-panels::page>
    @if($disableHtml5Validation ?? false)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Désactive la validation HTML5 native pour éviter l'erreur avec les champs required dans les repeaters
                setTimeout(function() {
                    const forms = document.querySelectorAll('form');
                    forms.forEach(form => {
                        form.setAttribute('novalidate', 'novalidate');
                    });
                    console.log('✓ Validation HTML5 désactivée - Filament gérera la validation');
                }, 100);
            });
        </script>
    @endif
</x-filament-panels::page>
