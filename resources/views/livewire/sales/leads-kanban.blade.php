<div x-data="kanbanBoard()">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-slate-900">Leads Pipeline</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($stages as $stage)
            <div class="card shadow-sm p-4">
                <h3 class="text-sm font-semibold text-slate-900 mb-3 capitalize">{{ $stage }}</h3>
                <div class="space-y-2 min-h-[200px]"
                     x-on:drop="handleDrop($event, '{{ $stage }}')"
                     x-on:dragover.prevent
                     x-on:dragenter.prevent>
                    @foreach($leads[$stage] as $lead)
                        <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm cursor-move hover:shadow-md transition-shadow"
                             draggable="true"
                             x-on:dragstart="handleDragStart($event, {{ $lead['id'] }}, '{{ $stage }}')">
                            <p class="text-sm font-medium text-slate-900">{{ $lead['name'] }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $lead['company'] }}</p>
                            <p class="text-xs font-semibold text-slate-700 mt-1">${{ number_format($lead['value']) }}</p>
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
                @this.call('moveLead', this.draggedId, this.draggedFrom, to);
            }
        }
    }
}
</script>
@endpush
