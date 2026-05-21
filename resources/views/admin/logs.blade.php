@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Activity log</h1>
    <p class="mt-1 text-sm text-white/60">Administrative actions across the system.</p>

    <div class="glass-card mt-6 overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-white/10 bg-slate-950/50 text-xs uppercase tracking-wide text-white/45">
                <tr>
                    <th class="px-4 py-3">When</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Action</th>
                    <th class="px-4 py-3">Subject</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($logs as $log)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 text-white/60">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3 text-white">{{ $log->user?->email ?? 'System' }}</td>
                        <td class="px-4 py-3 font-medium text-white">{{ $log->action }}</td>
                        <td class="px-4 py-3 text-xs text-white/55">
                            @if ($log->subject_type)
                                {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-white/55">No log entries yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
