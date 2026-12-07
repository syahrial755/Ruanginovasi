@php($info = ['pending' => ['Menunggu', 'warning'], 'resolved' => ['Selesai', 'success'], 'dismissed' => ['Diabaikan', 'secondary']][$report->status])
<span class="badge text-bg-{{ $info[1] }}">{{ $info[0] }}</span>
