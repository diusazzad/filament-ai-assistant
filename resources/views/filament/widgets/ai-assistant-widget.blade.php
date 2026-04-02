<x-filament-widgets::widget>
    <x-filament::section
        icon="heroicon-o-cpu-chip"
        icon-color="primary"
    >
        <x-slot name="heading">
            AI Dashboard Assistant
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::button
                color="gray"
                size="xs"
                wire:click="clearHistory"
                icon="heroicon-m-trash"
            >
                Clear
            </x-filament::button>
        </x-slot>

        <div class="flex flex-col h-[400px]">
            <!-- Chat History -->
            <div class="flex-1 overflow-y-auto space-y-4 p-2 mb-4 bg-gray-50/50 dark:bg-gray-900/50 rounded-lg border border-gray-100 dark:border-gray-800" id="ai-chat-history">
                @if(empty($history))
                    <div class="text-center text-gray-400 dark:text-gray-500 mt-10">
                        <p>How can I help you today? I can check orders, users, or database status.</p>
                    </div>
                @endif

                @foreach($history as $message)
                    <div @class([
                        'flex flex-col p-3 rounded-lg max-w-[85%]',
                        'self-end bg-primary-500 text-white ml-auto' => $message['role'] === 'user',
                        'self-start bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 mr-auto' => $message['role'] === 'assistant',
                    ])>
                        <span @class([
                            'text-[10px] uppercase font-bold mb-1',
                            'text-white/70' => $message['role'] === 'user',
                            'text-primary-500' => $message['role'] === 'assistant',
                        ])>
                            {{ ucfirst($message['role']) }}
                        </span>
                        <div class="text-sm prose dark:prose-invert">
                            {!! nl2br(e($message['content'])) !!}
                        </div>
                    </div>
                @endforeach

                @if($isProcessing)
                    <div class="flex items-center space-x-2 text-gray-400 self-start p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 italic text-sm">
                        <x-filament::loading-indicator class="h-4 w-4" />
                        <span>AI is thinking...</span>
                    </div>
                @endif
            </div>

            <!-- Input Area -->
            <div class="flex items-center space-x-2">
                <div class="flex-1">
                    <x-filament::input.wrapper>
                        <x-filament::input
                            type="text"
                            placeholder="Ask me anything about your data..."
                            wire:model="question"
                            wire:keydown.enter="ask"
                        />
                    </x-filament::input.wrapper>
                </div>
                <x-filament::button
                    wire:click="ask"
                    icon="heroicon-m-paper-airplane"
                    icon-alias="widgets::buttons.send"
                    size="sm"
                >
                    Send
                </x-filament::button>
            </div>
        </div>

        <script>
            // Simple auto-scroll to bottom
            const chatHistory = document.getElementById('ai-chat-history');
            const observer = new MutationObserver(() => {
                chatHistory.scrollTop = chatHistory.scrollHeight;
            });
            observer.observe(chatHistory, { childList: true, subtree: true });
        </script>
    </x-filament::section>
</x-filament-widgets::widget>
