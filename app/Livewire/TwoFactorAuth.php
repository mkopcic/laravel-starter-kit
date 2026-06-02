<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuth extends Component
{
    public bool $showQr = false;

    public string $qrCode = '';

    public string $secretKey = '';

    #[Validate('required|digits:6')]
    public string $code = '';

    public function enable(): void
    {
        $google2fa = new Google2FA;
        $user = Auth::user();

        $secret = $google2fa->generateSecretKey();
        $user->forceFill(['two_factor_secret' => encrypt($secret)])->save();

        $this->secretKey = $secret;
        $this->qrCode = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );
        $this->showQr = true;
    }

    public function confirm(): void
    {
        $this->validate();

        $user = Auth::user();
        $google2fa = new Google2FA;
        $secret = decrypt($user->two_factor_secret);

        if (! $google2fa->verifyKey($secret, $this->code)) {
            $this->addError('code', 'Invalid code. Please try again.');

            return;
        }

        $user->forceFill(['two_factor_confirmed_at' => now()])->save();
        $this->showQr = false;
        $this->code = '';

        session()->flash('success', 'Two-factor authentication enabled.');
    }

    public function disable(): void
    {
        Auth::user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->showQr = false;
    }

    public function render()
    {
        return view('livewire.two-factor-auth');
    }
}
