<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;

class CustomLogin extends Login
{
    protected string $view = 'filament.auth.login';

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')->label('Username or email')->required()->maxLength(190)->autocomplete('username')->autofocus();
    }

    protected function getCredentialsFromFormData(#[\SensitiveParameter] array $data): array
    {
        $login = strtolower(trim($data['email']));

        return [filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username' => $login, 'password' => $data['password']];
    }

    public function getLayout(): string
    {
        return 'filament-panels::components.layout.base';
    }

    protected function getLayoutData(): array
    {
        return [];
    }

    public function getHeading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getHeading();
        }

        return null;
    }

    public function getSubheading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getSubheading();
        }

        return null;
    }

    public function hasLogo(): bool
    {
        return false;
    }
}
