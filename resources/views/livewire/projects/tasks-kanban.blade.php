<div>
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-slate-900">Tasks</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" x-data="kanbanBoard()">
        @foreach($stages as $stage)
            <div class="card shadow-sm p-4">
                <h3 class="text-sm font-semibold text-slate-900 mb-3 capitalize">{{ str_replace('-', ' ', $stage) }}</h3>
                <div class="space-y-2 min-h-[200px]">
                    @foreach($tasks[$stage] as $task)
                        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                            <p class="text-sm font-medium text-slate-900">{{ $task['title'] }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $task['project'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
function kanbanBoard() {
    return {
        draggedId: null,
        draggedFrom: null,
        handleDragStart(event, id, from) {
            this.draggedId = id;
            this.draggedFrom = from;
        },
        handleDrop(event, to) {
            if (this.draggedFrom !== to) {
                @this.call('moveTask', this.draggedId, this.draggedFrom, to);
            }
        }
    }
}
</script>
@endpush
