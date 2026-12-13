@if ((bool) data_get(\App\Support\Site::content(), 'chatbot.enabled', false))
    <div x-data="siteChatbot()" class="fixed right-4 bottom-4 z-[70] sm:right-6 sm:bottom-6">
        <section x-show="open" x-cloak x-transition class="mb-3 w-[min(24rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-[#dbe6e9] bg-white shadow-[0_24px_70px_-24px_rgba(6,35,52,.35)]" aria-label="{{ __('Ask the website') }}">
            <header class="bg-navy px-5 py-4 text-white">
                <div class="flex items-center justify-between gap-4">
                    <div><p class="font-serif text-base font-semibold">{{ __('Ask UNESCO Zimbabwe') }}</p><p class="mt-1 text-xs text-white/70">{{ __('Answers from this website') }}</p></div>
                    <button type="button" @click="open=false" class="rounded-full p-2 text-white/75 hover:bg-white/10 hover:text-white" aria-label="{{ __('Close chat') }}">✕</button>
                </div>
            </header>
            <div class="max-h-80 space-y-4 overflow-y-auto bg-[#faf9f6] p-4" aria-live="polite">
                <p class="max-w-[90%] rounded-xl rounded-tl-sm bg-white p-3 text-sm leading-relaxed text-slate-700 shadow-sm">{{ __('Hello. Ask me about programmes, UNESCO initiatives, notices, or information published on this website.') }}</p>
                <template x-for="(message,index) in messages" :key="index">
                    <div class="ml-auto max-w-[92%] rounded-xl rounded-tr-sm bg-sky-100 p-3 text-sm leading-relaxed text-slate-800" x-text="message"></div>
                </template>
                <template x-if="answer">
                    <div class="max-w-[95%] rounded-xl rounded-tl-sm bg-white p-3 text-sm leading-relaxed text-slate-700 shadow-sm">
                        <p x-text="answer.answer"></p>
                        <div class="mt-3 border-t border-gray-100 pt-2">
                        <template x-for="(source,index) in answer.sources" :key="index">
                            <div class="mb-3 last:mb-0"><p x-text="source.excerpt"></p><a :href="source.url" class="mt-1 inline-block font-semibold text-primary underline" x-text="@js(__('Read: ')) + source.title"></a></div>
                        </template>
                        </div>
                    </div>
                </template>
                <p x-show="error" x-text="error" role="alert" class="rounded-xl bg-white p-3 text-sm text-red-700"></p>
                <p x-show="noAnswer" class="max-w-[95%] rounded-xl rounded-tl-sm bg-white p-3 text-sm leading-relaxed text-slate-700 shadow-sm">{{ __('I couldn’t find an answer in the website content. Please try another question or contact the Secretariat.') }}</p>
            </div>
            <form @submit.prevent="ask" class="flex gap-2 border-t border-gray-100 p-3">
                <label for="website-question" class="sr-only">{{ __('Your question') }}</label>
                <input id="website-question" x-model="question" minlength="2" maxlength="500" required placeholder="{{ __('Ask a question…') }}" class="min-w-0 flex-1 rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-primary focus:outline-none">
                <button type="submit" :disabled="loading" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white disabled:opacity-60" x-text="loading ? '…' : @js(__('Ask'))"></button>
            </form>
        </section>
        <button type="button" @click="open=!open" :aria-expanded="open" aria-label="{{ __('Ask the website') }}" class="ml-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary text-white shadow-lg ring-4 ring-white/80 transition hover:scale-105 hover:bg-navy">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-7 6 2.2-3H17a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h1"/></svg>
        </button>
    </div>
    <script>
        function siteChatbot(){return {open:false,question:'',messages:[],answer:null,noAnswer:false,error:null,loading:false,async ask(){const question=this.question.trim();if(!question||this.loading)return;this.messages.push(question);this.question='';this.answer=null;this.noAnswer=false;this.error=null;this.loading=true;try{const response=await fetch(@js(route('chatbot.ask',['language'=>app()->getLocale()])),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},body:JSON.stringify({question})});if(!response.ok)throw new Error(response.status===429?@js(__('Please wait a moment before asking another question.')):@js(__('The assistant is temporarily unavailable. Please try again or contact the Secretariat.')));const payload=await response.json();this.answer=payload.result;this.noAnswer=!payload.result;}catch(error){this.error=error.message || @js(__('The assistant is temporarily unavailable. Please try again.'));}finally{this.loading=false;}}}}
    </script>
@endif
