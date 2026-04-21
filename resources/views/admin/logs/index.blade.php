<x-admin-layout title="Logs">
    @php
        $showActor = $logs->getCollection()->whereNotNull('actor_email')->isNotEmpty();
    @endphp

    <div class="card">
        <h2>Audit logs</h2>
        <div class="muted">Newest first</div>
    </div>

    <div class="card">
        <table width="100%" cellpadding="6" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th align="left">When</th>
                    @if ($showActor)
                        <th align="left">Actioned by</th>
                    @endif
                    <th align="left">Action</th>
                    <th align="left">What</th>
                    <th align="left">Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="muted">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        @if ($showActor)
                            <td>{{ $log->actor_email ?? '—' }}</td>
                        @endif
                        <td><span class="pill">{{ $log->action }}</span></td>
                        <td class="muted">
                            @if ($log->subject_type)
                                {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                @if ($log->subject_name)
                                    — {{ $log->subject_name }}
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $log->message ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $showActor ? 5 : 4 }}" class="muted">No logs yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $logs->links() }}
        </div>
    </div>
</x-admin-layout>

