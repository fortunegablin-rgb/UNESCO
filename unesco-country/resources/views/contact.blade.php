@extends('layouts.app')

@section('title', __('Contact the Zimbabwe National Commission for UNESCO'))
@section('meta_description', __('Contact the ZIMNATCOM Secretariat: P. Bag CY 7732, Causeway, Harare. Physical address: 5th Floor, Block F, New Government Complex, Corner Samora Machel Avenue and S. Muzenda Street, Harare, Zimbabwe.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Contact Us')"
        :title="__('Contact the Zimbabwe National Commission for UNESCO')"
        :lead="__('We welcome enquiries from Government institutions, educational and research institutions, cultural organisations, media practitioners, civil society, development partners, young people and members of the public.')"
        :breadcrumbs="[['label' => 'Contact']]" />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    {{-- Addresses --}}
    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="rounded-xl border border-stone-deep bg-white p-7">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-sky text-unesco-deep ring-1 ring-sky-deep">
                        <x-ico name="mail" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 font-serif text-[1.15rem] font-semibold text-navy">{{ $contact['postal_label'] }}</h2>
                    <address class="mt-3 text-[15px] leading-relaxed not-italic text-slate-ink/85">
                        <strong class="font-semibold text-navy">{{ $org['name'] }}</strong><br>
                        @foreach ($contact['postal'] as $line)
                            {{ $line }}@if (! $loop->last)<br>@endif
                        @endforeach
                    </address>
                </div>

                <div class="rounded-xl border border-stone-deep bg-white p-7">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-sky text-unesco-deep ring-1 ring-sky-deep">
                        <x-ico name="pin" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 font-serif text-[1.15rem] font-semibold text-navy">{{ $contact['physical_label'] }}</h2>
                    <address class="mt-3 text-[15px] leading-relaxed not-italic text-slate-ink/85">
                        @foreach ($contact['physical'] as $line)
                            {{ $line }}@if (! $loop->last)<br>@endif
                        @endforeach
                    </address>
                </div>

                <div class="rounded-xl border border-navy bg-navy p-7 text-white">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-gold-soft ring-1 ring-white/20">
                        <x-ico name="institution" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 font-serif text-[1.15rem] font-semibold text-white">{{ __('Reporting Ministry') }}</h2>
                    <p class="mt-3 text-[15px] leading-relaxed text-white/80">{{ $org['ministry'] }}</p>
                    <p class="mt-4 border-t border-white/15 pt-4 text-[13.5px] text-white/60">
                        {{ __('Established') }} {{ $org['established'] }} {{ __('· UNESCO Member State since') }} {{ $org['member_state_since'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Enquiries --}}
    <section class="border-y border-stone-deep bg-white/30 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">

                {{-- Guidance --}}
                <div class="lg:col-span-5">
                    <x-section-heading :eyebrow="__('Enquiries')" :title="__('How to reach the right programme area')" />

                    <p class="mt-7 text-[15px] leading-relaxed text-slate-ink/85">
                        {{ $contact['general_note'] }}
                    </p>

                    <p class="mt-5 text-[15px] leading-relaxed text-slate-ink/85">
                        {{ $contact['programme_note'] }}
                    </p>

                    <ul class="mt-6 space-y-2">
                        @foreach ($sectors as $sector)
                            <li>
                                <a href="{{ zim_url('programmes.sector', ['sector' => $sector['slug']]) }}"
                                   class="focus-ring group flex items-center justify-between gap-3 border-b border-stone-deep py-2.5 text-[14.5px] font-medium text-slate-ink transition-colors hover:text-unesco-deep">
                                    {{ $sector['name'] }}
                                    <x-ico name="arrow-right" class="h-4 w-4 shrink-0 text-gold transition-transform group-hover:translate-x-1" />
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    @if (! empty($contact['email']) || ! empty($contact['phone']))
                        <div class="mt-8 space-y-2">
                            @if (! empty($contact['email']))
                                <a href="mailto:{{ $contact['email'] }}" class="focus-ring flex items-center gap-2.5 text-[14.5px] font-semibold text-unesco-deep hover:text-unesco">
                                    <x-ico name="mail" class="h-4 w-4" />
                                    {{ $contact['email'] }}
                                </a>
                            @endif
                            @if (! empty($contact['phone']))
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}" class="focus-ring flex items-center gap-2.5 text-[14.5px] font-semibold text-unesco-deep hover:text-unesco">
                                    <x-ico name="phone" class="h-4 w-4" />
                                    {{ $contact['phone'] }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="mt-8 rounded-lg border-l-4 border-gold bg-gold-tint px-5 py-4">
                            <p class="text-[14px] leading-relaxed text-slate-ink">
                                {{ __('Enquiries are received through the form on this page and directed to the relevant programme area by the Secretariat.') }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Form --}}
                <div class="lg:col-span-7">
                    <div class="rounded-xl border border-stone-deep bg-white p-7 md:p-9">
                        <p class="eyebrow text-gold">{{ __('Send an enquiry') }}</p>
                        <h2 class="mt-3 font-serif text-[1.5rem] font-semibold text-navy">{{ __('Contact the Secretariat') }}</h2>
                        <span class="rule-gold mt-4" aria-hidden="true"></span>

                        @if (session('contact_status'))
                            <div role="status"
                                 class="mt-6 flex items-start gap-3 rounded-lg border-l-4 border-leaf bg-leaf/5 px-5 py-4">
                                <x-ico name="check" class="mt-0.5 h-4 w-4 shrink-0 text-leaf" />
                                <p class="text-[14.5px] leading-relaxed text-slate-ink">{{ session('contact_status') }}</p>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div role="alert"
                                 class="mt-6 rounded-lg border-l-4 border-[#A8232F] bg-[#A8232F]/5 px-5 py-4">
                                <p class="text-[14px] font-semibold text-[#A8232F]">{{ __('Please correct the highlighted fields before submitting.') }}</p>
                                <ul class="mt-2 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="text-[13.5px] text-slate-ink/85">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ zim_url('contact.store') }}" method="POST" class="mt-7 space-y-6">
                            @csrf

                            <div class="grid gap-6 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-[13.5px] font-semibold text-navy">
                                        {{ __('Full name') }} <span class="text-[#A8232F]" aria-hidden="true">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" required value="{{ old('name') }}"
                                           autocomplete="name"
                                           class="focus-ring mt-2 w-full rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy placeholder:text-slate-ink/35 focus:border-unesco focus:outline-none @error('name') border-[#A8232F] @enderror">
                                    @error('name')
                                        <p class="mt-1.5 text-[12.5px] text-[#A8232F]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-[13.5px] font-semibold text-navy">
                                        {{ __('Email address') }} <span class="text-[#A8232F]" aria-hidden="true">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                           autocomplete="email"
                                           class="focus-ring mt-2 w-full rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy placeholder:text-slate-ink/35 focus:border-unesco focus:outline-none @error('email') border-[#A8232F] @enderror">
                                    @error('email')
                                        <p class="mt-1.5 text-[12.5px] text-[#A8232F]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="organisation" class="block text-[13.5px] font-semibold text-navy">
                                        Organisation <span class="font-normal text-slate-ink/50">{{ __('(optional)') }}</span>
                                    </label>
                                    <input type="text" id="organisation" name="organisation" value="{{ old('organisation') }}"
                                           autocomplete="organization"
                                           class="focus-ring mt-2 w-full rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy placeholder:text-slate-ink/35 focus:border-unesco focus:outline-none">
                                </div>

                                <div>
                                    <label for="phone" class="block text-[13.5px] font-semibold text-navy">
                                        {{ __('Telephone') }} <span class="font-normal text-slate-ink/50">{{ __('(optional)') }}</span>
                                    </label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                           autocomplete="tel"
                                           class="focus-ring mt-2 w-full rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy placeholder:text-slate-ink/35 focus:border-unesco focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="enquiry_area" class="block text-[13.5px] font-semibold text-navy">
                                    {{ __('Area of enquiry') }} <span class="text-[#A8232F]" aria-hidden="true">*</span>
                                </label>
                                <select id="enquiry_area" name="enquiry_area" required
                                        class="focus-ring mt-2 w-full rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy focus:border-unesco focus:outline-none @error('enquiry_area') border-[#A8232F] @enderror">
                                    <option value="">{{ __('Select the relevant area') }}</option>
                                    <option value="general" @selected(old('enquiry_area') === 'general')>{{ __('General enquiries') }}</option>
                                    @foreach ($sectors as $sector)
                                        <option value="{{ $sector['slug'] }}" @selected(old('enquiry_area') === $sector['slug'])>
                                            {{ $sector['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enquiry_area')
                                    <p class="mt-1.5 text-[12.5px] text-[#A8232F]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subject" class="block text-[13.5px] font-semibold text-navy">
                                    {{ __('Subject') }} <span class="text-[#A8232F]" aria-hidden="true">*</span>
                                </label>
                                <input type="text" id="subject" name="subject" required value="{{ old('subject') }}"
                                       class="focus-ring mt-2 w-full rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy placeholder:text-slate-ink/35 focus:border-unesco focus:outline-none @error('subject') border-[#A8232F] @enderror">
                                @error('subject')
                                    <p class="mt-1.5 text-[12.5px] text-[#A8232F]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="message" class="block text-[13.5px] font-semibold text-navy">
                                    Message <span class="text-[#A8232F]" aria-hidden="true">*</span>
                                </label>
                                <textarea id="message" name="message" rows="7" required
                                          class="focus-ring mt-2 w-full resize-y rounded-xl border border-stone-deep bg-white px-4 py-3 text-[15px] text-navy placeholder:text-slate-ink/35 focus:border-unesco focus:outline-none @error('message') border-[#A8232F] @enderror">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1.5 text-[12.5px] text-[#A8232F]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="consent" name="consent" value="1" @checked(old('consent'))
                                       class="focus-ring mt-1 h-4 w-4 shrink-0 rounded-xl border-stone-deep text-unesco-deep">
                                <label for="consent" class="text-[13px] leading-relaxed text-slate-ink/80">
                                    {{ __('I confirm that the Commission may use the details provided to respond to this enquiry.') }}
                                    <span class="text-[#A8232F]" aria-hidden="true">*</span>
                                </label>
                            </div>
                            @error('consent')
                                <p class="text-[12.5px] text-[#A8232F]">{{ $message }}</p>
                            @enderror

                            <button type="submit"
                                    class="focus-ring inline-flex items-center gap-2.5 rounded-md bg-navy px-6 py-3.5 text-[14.5px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                <x-ico name="mail" class="h-4 w-4" />
                                {{ __('Submit enquiry') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </div>

@endsection