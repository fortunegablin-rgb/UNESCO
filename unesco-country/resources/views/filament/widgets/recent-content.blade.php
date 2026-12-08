<x-filament-widgets::widget>
    <x-filament::section heading="Recently updated" description="Pick up where you left off. The latest eight updates across your content.">
        <div class="admin-table-scroll">
            <table class="admin-recent-table">
                <caption class="sr-only">Recently updated website content</caption>
                <thead><tr><th scope="col">Title</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col">Last updated</th></tr></thead>
                <tbody>
                    @forelse ($this->getRecords() as $record)
                        <tr>
                            <td><a href="{{ $record['url'] }}">{{ $record['title'] ?: 'Untitled' }}</a></td>
                            <td>{{ $record['type'] }}</td>
                            <td><x-filament::badge :color="match ($record['status']) { 'published', 'active', 'Available' => 'success', 'draft', 'upcoming' => 'warning', 'ongoing' => 'info', default => 'gray' }">{{ ucfirst($record['status'] ?? 'Unknown') }}</x-filament::badge></td>
                            <td><time datetime="{{ $record['updated_at']->toIso8601String() }}">{{ $record['updated_at']->diffForHumans() }}</time></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="admin-empty"><x-filament::icon icon="heroicon-o-document-plus" class="h-9 w-9" /><strong>Your next story starts here</strong><span>Create an article, event or publication above. Your latest updates will appear here.</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
