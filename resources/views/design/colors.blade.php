<x-app-layout>
    <x-slot name="title">{{ __('Design Colors') }}</x-slot>
    <x-slot name="header">{{ __('Stella\'s Cuisine Color System') }}</x-slot>

    @foreach ($palette['scales'] as $scale)
        <section class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5">{{ $scale['name'] }}</h2>
                <p class="text-muted mb-3">{{ $scale['note'] }}</p>
                <div class="d-flex gap-2 overflow-auto pb-2">
                    @foreach ($palette['steps'] as $index => $step)
                        <div class="text-center flex-shrink-0" style="width: 82px;">
                            <div class="rounded border"
                                 style="height: 88px; background: {{ $scale['hex'][$index] }};"
                                 title="{{ $scale['hex'][$index] }}"></div>
                            <div class="small fw-semibold mt-2">{{ $step }}</div>
                            <code class="small">{{ $scale['hex'][$index] }}</code>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach
</x-app-layout>
