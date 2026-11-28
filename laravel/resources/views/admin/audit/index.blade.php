@extends('admin.layout')
@section('title','Audit Log')
@section('content')
<div class="panel"><div class="toolbar"><h2 style="margin:0">Aktivitas Administrator</h2></div><table class="table"><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>Alamat IP</th></tr></thead><tbody>@forelse($logs as $log)<tr><td>{{ $log->created_at->format('d M Y H:i') }}</td><td>{{ $log->user?->name ?? 'Sistem' }}</td><td>{{ $log->action }}</td><td>{{ $log->ip_address }}</td></tr>@empty<tr><td colspan="4">Belum ada aktivitas tercatat.</td></tr>@endforelse</tbody></table>{{ $logs->links() }}</div>
@endsection
