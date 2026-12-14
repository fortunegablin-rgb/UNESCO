@if ($socialLinks)
    <div class="flex items-center gap-1 {{ $class }}" aria-label="{{ __('UNESCO Harare social media') }}">
        @foreach (['facebook' => 'Facebook', 'x' => 'X', 'youtube' => 'YouTube'] as $platform => $label)
            @if (! empty($socialLinks[$platform]))
                <a href="{{ $socialLinks[$platform] }}" target="_blank" rel="noopener noreferrer"
                   aria-label="{{ __('UNESCO Harare on :platform', ['platform' => $label]) }}"
                   title="{{ __('UNESCO Harare on :platform', ['platform' => $label]) }}"
                   class="focus-ring grid size-8 place-items-center rounded-full text-unesco-deep hover:bg-white/75">
                    <svg viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true">
                        @switch($platform)
                            @case('facebook') <path d="M14 21v-8h2.8l.4-3H14V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.2V10H8v3h2.6v8z"/> @break
                            @case('x') <path d="M17.3 3h3.1l-6.7 7.7L21.6 21h-6.2l-4.9-6.4L4.9 21H1.8L9 12.7 1.4 3h6.4l4.4 5.8L17.3 3Zm-1.1 16.2h1.7L6.8 4.7H5z"/> @break
                            @case('youtube') <path d="M21.5 7.1a2.8 2.8 0 0 0-2-2C17.8 4.6 12 4.6 12 4.6s-5.8 0-7.5.5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 2 12a29 29 0 0 0 .5 4.9 2.8 2.8 0 0 0 2 2c1.7.5 7.5.5 7.5.5s5.8 0 7.5-.5a2.8 2.8 0 0 0 2-2A29 29 0 0 0 22 12a29 29 0 0 0-.5-4.9ZM10 15.2V8.8l5.5 3.2z"/> @break
                        @endswitch
                    </svg>
                </a>
            @endif
        @endforeach
    </div>
@endif
