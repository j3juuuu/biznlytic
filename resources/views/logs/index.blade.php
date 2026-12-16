@extends('layouts.sidebar')

@section('title', 'Logs Aktivitas · BizInytic')
@section('heading', 'Logs Aktivitas')
@section('subheading', 'Riwayat login dan logout pengguna')

@section('content')
<div class="overflow-hidden rounded-2xl border border-[#F1E7EB] bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#F2E8EF]">
            <thead class="bg-[#FFF7FA]">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-[#8A8090]">#</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-[#8A8090]">Username</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-[#8A8090]">Email</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-[#8A8090]">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-[#8A8090]">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F2E8EF]">
                @forelse($logs as $log)
                    <tr class="hover:bg-[#FFF9FB]">
                        <td class="px-5 py-4 text-sm text-[#1F2937]">{{ $log->id }}</td>
                        <td class="px-5 py-4 text-sm font-medium text-[#1F2937]">{{ $log->username }}</td>
                        <td class="px-5 py-4 text-sm text-[#473E48]">{{ $log->email }}</td>
                        <td class="px-5 py-4 text-sm">
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $log->status === 'login' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $log->status === 'login' ? 'Login' : 'Logout' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-sm text-[#473E48]">{{ $log->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-[#7A6B76]">Belum ada data log aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">
    {{ $logs->links() }}
</div>
@endsection
