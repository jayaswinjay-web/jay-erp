<div class="card shadow-sm p-5">
    @if(isset($title))
        <h3 class="text-sm font-semibold text-slate-900 mb-4">{{ $title }}</h3>
    @endif
    <canvas id="{{ $id ?? 'chart-' . uniqid() }}" {{ $attributes }}></canvas>
</div>
