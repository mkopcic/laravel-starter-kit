<div>
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title">
                <i class="ti ti-robot me-2 text-primary"></i>AI Assistant
            </h3>
            @if($messages)
                <button wire:click="clearChat" class="btn btn-sm btn-ghost-secondary">
                    <i class="ti ti-trash me-1"></i>Clear
                </button>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="overflow-auto p-3" style="height: 400px;" id="chat-messages">
                @if(empty($messages))
                    <div class="text-center py-5">
                        <i class="ti ti-message-circle opacity-25" style="font-size:3rem"></i>
                        <p class="mt-2 opacity-50">Ask me anything…</p>
                    </div>
                @endif

                @foreach($messages as $message)
                    @if($message['role'] === 'user')
                        <div class="d-flex justify-content-end mb-3">
                            <div class="bg-primary text-white rounded p-2 px-3" style="max-width:75%">
                                {{ $message['content'] }}
                            </div>
                        </div>
                    @else
                        <div class="d-flex mb-3 gap-2">
                            <span class="avatar avatar-sm bg-primary-lt flex-shrink-0">
                                <i class="ti ti-robot"></i>
                            </span>
                            <div class="bg-base-100 border rounded p-2 px-3" style="max-width:75%; white-space:pre-wrap">{{ $message['content'] }}</div>
                        </div>
                    @endif
                @endforeach

                <div wire:loading wire:target="send" class="d-flex mb-3 gap-2">
                    <span class="avatar avatar-sm bg-primary-lt flex-shrink-0">
                        <i class="ti ti-robot"></i>
                    </span>
                    <div class="border rounded p-2 px-3">
                        <span class="animated-dots">Thinking</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer p-2">
            <form wire:submit="send" class="d-flex gap-2">
                <input type="text" wire:model="input"
                       class="form-control @error('input') is-invalid @enderror"
                       placeholder="Type a message…"
                       wire:loading.attr="disabled"
                       wire:target="send"
                       autocomplete="off">
                <button type="submit" class="btn btn-primary"
                        wire:loading.attr="disabled" wire:target="send">
                    <i class="ti ti-send"></i>
                </button>
            </form>
            @error('input')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:updated', () => {
        const el = document.getElementById('chat-messages');
        if (el) el.scrollTop = el.scrollHeight;
    });
</script>
@endpush
