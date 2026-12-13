<x-filament-panels::page>
    <form wire:submit="save" class="site-content-manager space-y-6" x-data="{ section: 'home' }">
        <div class="admin-editor-toolbar">
            <div><span class="admin-eyebrow">WEBSITE EDITOR</span><p>Update your website, one section at a time.</p></div>
            <div class="flex flex-wrap items-center gap-3">
                <label class="text-sm font-medium">Content language<select wire:model.live="locale" class="ml-2 rounded-lg border-gray-300 text-sm"><option value="en">English</option><option value="fr">Français</option></select><span class="block text-xs font-normal text-gray-500">Save before switching languages.</span></label>
                <span wire:dirty class="admin-unsaved">Unsaved changes</span>
                <x-filament::button tag="a" href="{{ url('/' . $locale) }}" target="_blank" color="gray" icon="heroicon-o-arrow-top-right-on-square">View website</x-filament::button>
                <x-filament::button type="submit" wire:loading.attr="disabled" icon="heroicon-o-check">Save changes</x-filament::button>
            </div>
        </div>
        @if ($errors->any())
            <div role="alert" class="admin-validation"><strong>Some changes need your attention.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <nav class="admin-editor-tabs" aria-label="Website sections">
            @foreach (['home' => 'Home banner', 'notices' => 'Notices', 'about' => 'About', 'leadership' => 'Leadership', 'gallery' => 'Gallery', 'pictures' => 'Pictures & assistant'] as $key => $label)
                <button type="button" @click="section = '{{ $key }}'" :aria-current="section === '{{ $key }}' ? 'true' : 'false'" :class="{ 'is-active': section === '{{ $key }}' }">{{ $label }}</button>
            @endforeach
        </nav>
        <section x-show="section === 'home'" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Home banner</h2>
            <p class="mt-1 text-sm text-gray-500">Change the words and pictures visitors see at the top of the homepage.</p>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <label class="block text-sm font-medium">Large banner word<input wire:model="data.hero.banner" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium">Small heading above the banner<input wire:model="data.hero.eyebrow" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium md:col-span-2">Banner heading<input wire:model="data.hero.title" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium md:col-span-2">Introduction<textarea wire:model="data.hero.lead" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="3"></textarea></label>
                <label class="block text-sm font-medium md:col-span-2">Additional line<textarea wire:model="data.hero.supporting" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="2"></textarea></label>
            </div>
            <div class="mt-6 text-sm font-medium">Upload the small flag video shown in the header
                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose a flag video<input wire:model="headerFlagVideoUpload" type="file" accept="video/mp4,video/webm" class="sr-only"></label>
                @if ($headerFlagVideoUpload)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $headerFlagVideoUpload->getClientOriginalName() }}</span>@endif
                <span wire:loading wire:target="headerFlagVideoUpload" class="text-xs text-blue-700">Uploading…</span>
            </div>
            <div class="mt-6 text-sm font-medium">Upload banner pictures
                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose pictures<input wire:model="bannerImageUploads" type="file" accept="image/*" multiple class="sr-only"></label>
                @foreach ($bannerImageUploads as $upload)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $upload->getClientOriginalName() }}</span>@endforeach
                <span wire:loading wire:target="bannerImageUploads" class="text-xs text-blue-700">Uploading…</span>
            </div>
            <div class="mt-7 space-y-4">
                <div class="flex items-center justify-between"><h3 class="font-semibold">Banner pictures</h3><button type="button" wire:click="addRow('hero_images')" class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Add a picture</button></div>
                @foreach ($data['hero_images'] as $index => $slide)
                    <div wire:key="banner-picture-{{ $index }}" class="grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-[1fr_1fr_auto] dark:bg-gray-800">
                        <label class="text-sm font-medium">Picture location or web address<input wire:model="data.hero_images.{{ $index }}.src" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium">Picture description<input wire:model="data.hero_images.{{ $index }}.caption" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <button type="button" wire:click="removeRow('hero_images', {{ $index }})" class="self-end px-3 py-2 text-sm font-semibold text-red-700 underline">Remove</button>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 text-sm font-medium">Upload banner videos
                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose banner videos<input wire:model="heroSlideUploads" type="file" accept="video/mp4,video/webm" multiple class="sr-only"></label>
                @foreach ($heroSlideUploads as $upload)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $upload->getClientOriginalName() }}</span>@endforeach
                <span wire:loading wire:target="heroSlideUploads" class="text-xs text-blue-700">Uploading…</span>
            </div>
            <div class="mt-7 space-y-4">
                <div class="flex items-center justify-between"><h3 class="font-semibold">Banner videos</h3><button type="button" wire:click="addRow('hero_slides')" class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Add a video</button></div>
                @foreach ($data['hero_slides'] as $index => $slide)
                    <div wire:key="banner-video-{{ $index }}" class="grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-[1fr_1fr_auto] dark:bg-gray-800">
                        <label class="text-sm font-medium">Video location or web address<input wire:model="data.hero_slides.{{ $index }}.src" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium">Video description<input wire:model="data.hero_slides.{{ $index }}.caption" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <button type="button" wire:click="removeRow('hero_slides', {{ $index }})" class="self-end px-3 py-2 text-sm font-semibold text-red-700 underline">Remove</button>
                    </div>
                @endforeach
            </div>

        </section>

        <section x-show="section === 'notices'" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Notices and homepage ticker</h2>
            <p class="mt-1 text-sm text-gray-500">These notices appear on the homepage and in the moving notice strip.</p>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <label class="block text-sm font-medium">Notice section heading<input wire:model="data.notices_heading" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium">Ticker speed in seconds<input wire:model="data.ticker_speed" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="number" min="20" max="120"></label>
                <label class="block text-sm font-medium">Notice page introduction<input wire:model="data.notices_lead" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium">Message when there are no notices<input wire:model="data.notices_empty" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
            </div>
            <div class="mt-7 space-y-4">
                <div class="flex items-center justify-between"><h3 class="font-semibold">Current notices</h3><button type="button" wire:click="addRow('notices')" class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Add a notice</button></div>
                @foreach ($data['notices'] as $index => $notice)
                    <div wire:key="notice-{{ $index }}" class="grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-2 dark:bg-gray-800">
                        <label class="text-sm font-medium">Notice title<input wire:model="data.notices.{{ $index }}.title" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium">Date<input wire:model="data.notices.{{ $index }}.date" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="date"></label>
                        <label class="text-sm font-medium md:col-span-2">Notice details<textarea wire:model="data.notices.{{ $index }}.body" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="2"></textarea></label>
                        <label class="text-sm font-medium">Related web address (optional)<input wire:model="data.notices.{{ $index }}.url" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="url"></label>
                        <button type="button" wire:click="removeRow('notices', {{ $index }})" class="self-end justify-self-start px-3 py-2 text-sm font-semibold text-red-700 underline">Remove notice</button>
                    </div>
                @endforeach
            </div>
        </section>

        <section x-show="section === 'about'" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">About the Commission</h2>
            <p class="mt-1 text-sm text-gray-500">Edit the introduction shown on the About page.</p>
            <div class="mt-5 space-y-4">
                <label class="block text-sm font-medium">Introduction heading<textarea wire:model="data.about_intro" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="2"></textarea></label>
                <label class="block text-sm font-medium">About page paragraphs<textarea wire:model="data.about_body" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="8"></textarea><span class="mt-1 block text-xs font-normal text-gray-500">Separate paragraphs with a blank line.</span></label>
                <h3 class="font-semibold">Programme area introductions</h3>
                @foreach ($data['areas'] as $slug => $area)
                    <label class="block text-sm font-medium">{{ $area['name'] }} introduction<textarea wire:model="data.areas.{{ $slug }}.intro" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="3"></textarea><span class="mt-1 block text-xs font-normal text-gray-500">Separate paragraphs with a blank line.</span></label>
                @endforeach
            </div>
        </section>

        <section x-show="section === 'leadership'" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Leadership and Chairperson message</h2>
            <p class="mt-1 text-sm text-gray-500">Update names, roles, portraits and the Chairperson’s message.</p>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <label class="block text-sm font-medium">Chairperson name<input wire:model="data.chairperson.name" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium">Chairperson title<input wire:model="data.chairperson.role" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <div class="md:col-span-2 text-sm font-medium">Chairperson portrait
                    <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose a portrait<input wire:model="chairpersonPhotoUpload" type="file" accept="image/*" class="sr-only"></label>
                    @if ($chairpersonPhotoUpload)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $chairpersonPhotoUpload->getClientOriginalName() }}</span>@endif
                    <span wire:loading wire:target="chairpersonPhotoUpload" class="text-xs text-blue-700">Uploading…</span>
                </div>
                <label class="block text-sm font-medium md:col-span-2">Message heading<input wire:model="data.chair_message.title" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                <label class="block text-sm font-medium md:col-span-2">Message paragraphs<textarea wire:model="data.chair_message_body" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" rows="8"></textarea><span class="mt-1 block text-xs font-normal text-gray-500">Separate paragraphs with a blank line.</span></label>
            </div>
            <div class="mt-7 space-y-4">
                <div class="flex items-center justify-between"><h3 class="font-semibold">Commission leadership</h3><button type="button" wire:click="addRow('leadership')" class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Add a person</button></div>
                @foreach ($data['leadership'] as $index => $person)
                    <div wire:key="leader-{{ $index }}" class="grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-2 dark:bg-gray-800">
                        <label class="text-sm font-medium">Name<input wire:model="data.leadership.{{ $index }}.name" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium">Role or title<input wire:model="data.leadership.{{ $index }}.role" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <div class="md:col-span-2 text-sm font-medium">Portrait for {{ $person['name'] ?? 'this person' }}
                            <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose a portrait<input wire:model="leadershipPhotoUploads.{{ $index }}" type="file" accept="image/*" class="sr-only"></label>
                            @if ($leadershipPhotoUploads[$index] ?? null)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $leadershipPhotoUploads[$index]->getClientOriginalName() }}</span>@endif
                            <span wire:loading wire:target="leadershipPhotoUploads.{{ $index }}" class="text-xs text-blue-700">Uploading…</span>
                        </div>
                        <label class="text-sm font-medium">Short description<input wire:model="data.leadership.{{ $index }}.note" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <button type="button" wire:click="removeRow('leadership', {{ $index }})" class="self-end justify-self-start px-3 py-2 text-sm font-semibold text-red-700 underline">Remove person</button>
                    </div>
                @endforeach
            </div>
        </section>

        <section x-show="section === 'gallery'" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Photo and video galleries</h2>
            <p class="mt-1 text-sm text-gray-500">Choose pictures or videos from your device, or add an item that is already on the website. Captions and descriptions can be edited below.</p>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <div class="text-sm font-medium">Upload gallery photographs
                    <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose photographs<input wire:model="galleryPhotoUploads" type="file" accept="image/*" multiple class="sr-only"></label>
                    @foreach ($galleryPhotoUploads as $upload)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $upload->getClientOriginalName() }}</span>@endforeach
                    <span wire:loading wire:target="galleryPhotoUploads" class="text-xs text-blue-700">Uploading…</span>
                </div>
                <div class="text-sm font-medium">Upload gallery videos (MP4 or WebM)
                    <label class="mt-2 inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Choose videos<input wire:model="galleryVideoUploads" type="file" accept="video/mp4,video/webm" multiple class="sr-only"></label>
                    @foreach ($galleryVideoUploads as $upload)<span class="mt-2 block text-sm text-blue-700">Selected: {{ $upload->getClientOriginalName() }}</span>@endforeach
                    <span wire:loading wire:target="galleryVideoUploads" class="text-xs text-blue-700">Uploading…</span>
                </div>
            </div>
            <div class="mt-7 space-y-4">
                <div class="flex items-center justify-between"><h3 class="font-semibold">Gallery photographs</h3><button type="button" wire:click="addRow('gallery_photos')" class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Add a photograph</button></div>
                @foreach ($data['gallery_photos'] as $index => $photo)
                    <div wire:key="gallery-photo-{{ $index }}" class="grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-2 dark:bg-gray-800">
                        <label class="text-sm font-medium">Photograph title<input wire:model="data.gallery_photos.{{ $index }}.title" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium">Picture location or web address<input wire:model="data.gallery_photos.{{ $index }}.src" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium md:col-span-2">Caption<input wire:model="data.gallery_photos.{{ $index }}.caption" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <button type="button" wire:click="removeRow('gallery_photos', {{ $index }})" class="justify-self-start px-3 py-2 text-sm font-semibold text-red-700 underline">Remove photograph</button>
                    </div>
                @endforeach
            </div>
            <div class="mt-7 space-y-4">
                <div class="flex items-center justify-between"><h3 class="font-semibold">Gallery videos</h3><button type="button" wire:click="addRow('gallery_videos')" class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Add a video</button></div>
                @foreach ($data['gallery_videos'] as $index => $video)
                    <div wire:key="gallery-video-{{ $index }}" class="grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-2 dark:bg-gray-800">
                        <label class="text-sm font-medium">Video title<input wire:model="data.gallery_videos.{{ $index }}.title" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium">Video location or web address<input wire:model="data.gallery_videos.{{ $index }}.src" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <label class="text-sm font-medium md:col-span-2">Caption<input wire:model="data.gallery_videos.{{ $index }}.caption" class="mt-1 block w-full rounded-lg border-gray-300 text-sm" type="text"></label>
                        <button type="button" wire:click="removeRow('gallery_videos', {{ $index }})" class="justify-self-start px-3 py-2 text-sm font-semibold text-red-700 underline">Remove video</button>
                    </div>
                @endforeach
            </div>
        </section>

        <section x-show="section === 'pictures'" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Website chatbot</h2>
            <p class="mt-1 text-sm text-gray-500">When switched on, the chatbot answers using information from this website.</p>
            <label class="mt-4 inline-flex items-center gap-3 text-sm font-medium"><input wire:model="data.chatbot_enabled" type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"> Show the chatbot on the website</label>
        </section>

        <section x-show="section === 'pictures'" x-cloak class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div><h2 class="text-lg font-semibold">Replace website pictures</h2><p class="mt-1 max-w-2xl text-sm text-gray-500">Choose a replacement picture for any item. The original picture is kept and can be restored.</p></div>
                <input type="search" placeholder="Find a picture…" aria-label="Find a picture" x-data x-on:input="$dispatch('filter-image-inventory', $event.target.value)" class="rounded-lg border-gray-300 text-sm">
            </div>
            <div class="mt-5" x-data="{filter:''}" x-on:filter-image-inventory.window="filter=$event.detail.toLowerCase()">
                @foreach ($imageSections as $section => $indexes)
                    <section class="mb-6 rounded-lg border-2 border-slate-300 p-4 dark:border-slate-600">
                        <h3 class="border-b-2 border-slate-300 pb-2 text-base font-semibold dark:border-slate-600">{{ $section }}</h3>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($indexes as $index)
                                @php($row = $imageRows[$index])
                                <div class="grid gap-3 py-4 md:grid-cols-[minmax(0,1fr)_16rem] md:items-center" x-show="!filter || @js(strtolower($row['label'] . ' ' . $section)).includes(filter)">
                                    <div class="flex min-w-0 items-center gap-3">
                                        @if ($row['preview'])<img src="{{ $row['preview'] }}" alt="" class="h-12 w-16 shrink-0 rounded border-2 border-slate-300 object-cover dark:border-slate-600">@endif
                                        <span class="text-sm font-medium">{{ $row['label'] }}</span>
                                    </div>
                                    <div class="space-y-2">
                                        <label for="picture-upload-{{ $index }}" class="inline-flex cursor-pointer rounded-md border-2 border-blue-800 bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700">Choose a replacement picture</label>
                                        <input id="picture-upload-{{ $index }}" wire:model="imageUploads.{{ $index }}" type="file" accept="image/*" class="sr-only">
                                        @error('imageUploads.' . $index)<span class="block text-xs font-semibold text-red-700">{{ $message }}</span>@enderror
                                        @if ($imageUploads[$index] ?? null)
                                            <span class="block text-xs text-blue-700">Selected: {{ $imageUploads[$index]->getClientOriginalName() }}</span>
                                            <button type="button" wire:click="replaceImage({{ $index }})" wire:loading.attr="disabled" wire:target="replaceImage" class="rounded-md border-2 border-emerald-800 bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Replace picture now</button>
                                        @endif
                                        @if ($row['replacement'])<span class="block text-xs font-semibold text-emerald-700">A replacement picture is in use.</span>@endif
                                        <button type="button" wire:click="clearImageOverride({{ $index }})" class="rounded-md border-2 border-slate-500 px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-slate-100 dark:border-slate-400 dark:text-blue-300 dark:hover:bg-slate-800">Use original picture</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </section>

        <div class="admin-editor-footer">
            <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-800 disabled:opacity-60"><span wire:loading.remove wire:target="save">Save website changes</span><span wire:loading wire:target="save">Saving changes…</span></button>
        </div>
    </form>

</x-filament-panels::page>
