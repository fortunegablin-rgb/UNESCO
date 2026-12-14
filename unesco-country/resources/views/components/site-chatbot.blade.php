@if ((bool) data_get(\App\Support\Site::content(), 'chatbot.enabled', false))
    <div x-data="siteChatbot()" @keydown.escape="if (open) { $event.stopPropagation(); closeChat() }" class="site-chat">
        <section id="website-chat" x-show="open" x-cloak x-transition.opacity class="site-chat-panel" aria-labelledby="website-chat-heading">
            <header class="site-chat-header">
                <span class="site-chat-mark"><x-ico name="communication" class="h-5 w-5" aria-hidden="true" /></span>
                <div>
                    <h2 id="website-chat-heading">{{ __('Ask ZIMNATCOM') }}</h2>
                    <p>{{ __('Answers from the ZIMNATCOM website') }}</p>
                </div>
                <button type="button" x-ref="close" @click="closeChat()" class="site-chat-close" aria-label="{{ __('Close chat') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/></svg>
                </button>
            </header>

            <div class="site-chat-log" x-ref="log" role="log" aria-label="{{ __('Chat conversation') }}">
                <p class="site-chat-bubble">{{ __('Hello. Ask me about programmes, UNESCO initiatives, notices, or information published on this website.') }}</p>
                <div class="site-chat-prompts" x-show="!messages.length">
                    @foreach ([__('Education programmes'), __('World Heritage'), __('Public notices')] as $prompt)
                        <button type="button" @click="ask(@js($prompt))">{{ $prompt }} <span aria-hidden="true">↗</span></button>
                    @endforeach
                </div>
                <template x-for="(message, index) in messages" :key="index">
                    <div class="site-chat-turn">
                        <p class="site-chat-bubble site-chat-question" x-text="message.question"></p>
                        <p class="site-chat-bubble site-chat-progress" x-show="message.pending">{{ __('Searching the website…') }}</p>
                        <template x-if="message.answer">
                            <div class="site-chat-bubble">
                                <p x-text="message.answer.answer"></p>
                                <div class="site-chat-sources" x-show="message.answer.sources?.length">
                                    <p>{{ __('Sources') }}</p>
                                    <template x-for="(source, sourceIndex) in message.answer.sources" :key="sourceIndex">
                                        <div class="site-chat-source">
                                            <a :href="source.url"><span x-text="source.title"></span><span aria-hidden="true">↗</span></a>
                                            <p x-text="source.excerpt"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <p class="site-chat-bubble site-chat-error" x-show="message.error" x-text="message.error" role="alert"></p>
                        <p class="site-chat-bubble" x-show="message.noAnswer">{{ __('I couldn’t find an answer in the website content. Please try another question or contact the Secretariat.') }}</p>
                    </div>
                </template>
            </div>

            <form @submit.prevent="ask(question)" class="site-chat-form">
                <label for="website-question" class="sr-only">{{ __('Your question') }}</label>
                <input id="website-question" type="text" x-model="question" minlength="2" maxlength="500" required autocomplete="off" placeholder="{{ __('Ask a question…') }}">
                <button type="submit" :disabled="loading || question.trim().length < 2" aria-label="{{ __('Ask') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6"/></svg>
                </button>
            </form>
        </section>

        <button type="button" x-ref="launcher" x-show="!open" @click="openChat()" :aria-expanded="open" aria-controls="website-chat" class="site-chat-launcher">
            <x-ico name="communication" class="h-5 w-5" aria-hidden="true" />
            {{ __('Ask ZIMNATCOM') }}
        </button>
    </div>
    <script>
        function siteChatbot() {
            return {
                open: false,
                question: '',
                messages: [],
                loading: false,
                openChat() {
                    this.open = true;
                    this.$nextTick(() => this.$refs.close.focus());
                },
                closeChat() {
                    this.open = false;
                    this.$nextTick(() => this.$refs.launcher.focus());
                },
                scrollToLatest() {
                    this.$nextTick(() => {
                        this.$refs.log.scrollTop = this.$refs.log.scrollHeight;
                    });
                },
                async ask(value) {
                    const question = value.trim();
                    if (question.length < 2 || this.loading) return;

                    const index = this.messages.length;
                    this.messages.push({ question, pending: true, answer: null, noAnswer: false, error: null });
                    this.question = '';
                    this.loading = true;
                    this.scrollToLatest();

                    const unavailable = @js(__('The assistant is temporarily unavailable. Please try again or contact the Secretariat.'));
                    try {
                        const response = await fetch(@js(route('chatbot.ask', ['language' => app()->getLocale()])), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ question }),
                        });
                        if (response.status === 429) {
                            this.messages[index].error = @js(__('Please wait a moment before asking another question.'));
                            return;
                        }
                        if (!response.ok) throw new Error(unavailable);
                        const { result } = await response.json();
                        this.messages[index].answer = result;
                        this.messages[index].noAnswer = !result;
                    } catch {
                        this.messages[index].error = unavailable;
                    } finally {
                        this.messages[index].pending = false;
                        this.loading = false;
                        this.scrollToLatest();
                    }
                },
            };
        }
    </script>
@endif
