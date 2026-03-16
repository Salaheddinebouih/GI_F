<?php

namespace App\Enums;

enum HeroIcon: string
{
    // Common icons
    case SUN = 'heroicon-o-sun';
    case BATTERY = 'heroicon-o-battery-100';
    case HOME = 'heroicon-o-home';
    case BOLT = 'heroicon-o-bolt';
    case WRENCH = 'heroicon-o-wrench-screwdriver';
    case CHART = 'heroicon-o-chart-bar';
    case LEAF = 'heroicon-o-leaf';
    case COGS = 'heroicon-o-cog-6-tooth';
    case CHECK = 'heroicon-o-check-circle';
    case STAR = 'heroicon-o-star';
    case ZAPS = 'heroicon-o-lightning-bolt';
    case SHIELD = 'heroicon-o-shield-check';
    case USERS = 'heroicon-o-users';
    case GLOBE = 'heroicon-o-globe-alt';
    case DOCUMENT = 'heroicon-o-document';
    case BRIEFCASE = 'heroicon-o-briefcase';
    case PHONE = 'heroicon-o-phone';
    case ENVELOPE = 'heroicon-o-envelope';
    case LOCATION = 'heroicon-o-map-pin';
    case CLOCK = 'heroicon-o-clock';
    case CALENDAR = 'heroicon-o-calendar';
    case DOWNLOAD = 'heroicon-o-arrow-down-tray';
    case EXTERNAL = 'heroicon-o-arrow-top-right-on-square';
    case ARROW_RIGHT = 'heroicon-o-arrow-right';
    case PLUS = 'heroicon-o-plus';
    case MINUS = 'heroicon-o-minus';
    case SEARCH = 'heroicon-o-magnifying-glass';
    case BELL = 'heroicon-o-bell';
    case HEART = 'heroicon-o-heart';
    case SHARE = 'heroicon-o-share';
    case AWARD = 'heroicon-o-trophy';
    case EYE = 'heroicon-o-eye';
    case TARGET = 'heroicon-o-target';
    case POWER = 'heroicon-o-power';

    /**
     * Retourne le label lisible pour l'icon
     */
    public function label(): string
    {
        return match($this) {
            self::SUN => '☀️ Soleil',
            self::BATTERY => '🔋 Batterie',
            self::HOME => '🏠 Maison',
            self::BOLT => '⚡ Éclair',
            self::WRENCH => '🔧 Clés',
            self::CHART => '📊 Graphique',
            self::LEAF => '🍃 Feuille',
            self::COGS => '⚙️ Paramètres',
            self::CHECK => '✅ Vérifier',
            self::STAR => '⭐ Étoile',
            self::ZAPS => '⚡ Zaps',
            self::SHIELD => '🛡️ Bouclier',
            self::USERS => '👥 Utilisateurs',
            self::GLOBE => '🌐 Globe',
            self::DOCUMENT => '📄 Document',
            self::BRIEFCASE => '💼 Attaché-case',
            self::PHONE => '☎️ Téléphone',
            self::ENVELOPE => '✉️ Enveloppe',
            self::LOCATION => '📍 Localisation',
            self::CLOCK => '⏰ Horloge',
            self::CALENDAR => '📅 Calendrier',
            self::DOWNLOAD => '⬇️ Télécharger',
            self::EXTERNAL => '↗️ Externe',
            self::ARROW_RIGHT => '→ Flèche droite',
            self::PLUS => '➕ Plus',
            self::MINUS => '➖ Moins',
            self::SEARCH => '🔍 Rechercher',
            self::BELL => '🔔 Notification',
            self::HEART => '❤️ Cœur',
            self::EYE => '👁️ Œil',
            self::TARGET => '🎯 Cible',
            self::POWER => '⚡ Puissance',
            self::SHARE => '📤 Partager',
            self::AWARD => '🏆 Trophée',
        };
    }

    /**
     * Retourne toutes les options pour un select
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $icon) {
            $options[$icon->value] = $icon->label();
        }
        return $options;
    }
}
