<x-admin-layout title="Logs">
    <div class="card">
        <h2>Audit logs</h2>
        <div class="muted">Newest first</div>
    </div>

    <div class="card">
        <table width="100%" cellpadding="6" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th align="left">When</th>
                    <th align="left">Who</th>
                    <th align="left">Action</th>
                    <th align="left">What</th>
                    <th align="left">Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="muted">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $log->actor_email ?? '—' }}</td>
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
                        <td colspan="5" class="muted">No logs yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $logs->links() }}
        </div>
    </div>
</x-admin-layout>

