<div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="ti ti-shield-lock me-2 text-primary"></i>Two-Factor Authentication</h3>
        </div>
        <div class="card-body">
            @if(auth()->user()->two_factor_confirmed_at)
                <div class="alert alert-success mb-3">
                    <i class="ti ti-circle-check me-2"></i>2FA is <strong>enabled</strong> on your account.
                </div>
                <button wire:click="disable" wire:confirm="Disable two-factor authentication?" class="btn btn-danger">
                    <i class="ti ti-shield-off me-1"></i>Disable 2FA
                </button>

            @elseif($showQr)
                <p class="mb-3">Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.):</p>
                <div class="mb-3">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCode) }}" alt="2FA QR Code" class="border rounded p-2">
                </div>
                <p class="text-secondary small mb-3">Or enter this key manually: <code>{{ $secretKey }}</code></p>
                <form wire:submit="confirm" class="d-flex gap-2 align-items-start">
                    <div>
                        <input type="text" wire:model="code" class="form-control @error('code') is-invalid @enderror"
                               placeholder="6-digit code" maxlength="6" inputmode="numeric" autocomplete="one-time-code">
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Confirm & Enable</button>
                </form>

            @else
                <p class="text-secondary mb-3">Add an extra layer of security to your account using an authenticator app.</p>
                <button wire:click="enable" class="btn btn-primary">
                    <i class="ti ti-shield-plus me-1"></i>Enable 2FA
                </button>
            @endif
        </div>
    </div>
</div>
