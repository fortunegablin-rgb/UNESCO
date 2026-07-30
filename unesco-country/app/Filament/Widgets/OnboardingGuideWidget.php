<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class OnboardingGuideWidget extends Widget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected string $view = 'filament.widgets.onboarding-guide-widget';
}
