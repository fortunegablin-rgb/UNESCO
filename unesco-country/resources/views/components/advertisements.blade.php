@props(['placement' => 'homepage'])
@php($advertisements = \App\Models\Advertisement::visible()->where('placement', $placement)->orderBy('sort_order')->orderBy('id')->get())
@if ($advertisements->isNotEmpty())
    <section class="site-advertisements shell" aria-label="{{ __('Advertisements') }}">
        @foreach ($advertisements as $advertisement)
            <aside class="site-advertisement">
                @if ($advertisement->image)<a href="{{ $advertisement->target_url }}" class="site-advertisement-image"><img src="{{ \App\Support\Site::image('storage/'.$advertisement->image) }}" alt="{{ $advertisement->title }}" loading="lazy"></a>@endif
                <div class="site-advertisement-copy"><p class="site-advertisement-label">{{ __('Advertisement') }}</p><h2><a href="{{ $advertisement->target_url }}">{{ $advertisement->title }}</a></h2>@if ($advertisement->summary)<p>{{ $advertisement->summary }}</p>@endif<a class="site-advertisement-link" href="{{ $advertisement->target_url }}">{{ $advertisement->link_label ?: __('Find out more') }} <span aria-hidden="true">→</span></a></div>
            </aside>
        @endforeach
    </section>
@endif
