<x-layouts.admin title="Activity log">
    <x-admin.page-header title="Activity log" eyebrow="Audit" description="Every change made in the dashboard, newest first." />

    @if ($activities->isEmpty())
        <x-admin.empty-state icon="activity" title="No activity yet" />
    @else
        <div class="card divide-y divide-line">
            @foreach ($activities as $activity)
                @include('admin.partials.activity-row')
            @endforeach
        </div>
        <div class="mt-8">{{ $activities->links() }}</div>
    @endif
</x-layouts.admin>
