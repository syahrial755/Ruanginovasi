@extends('layouts.admin')
@section('judul', 'Dasbor Admin')

@section('konten')
<h1 class="h3 fw-bold">Dasbor Admin</h1>
<p class="text-secondary">Statistik platform RuangInovasi.</p>

<div class="row g-3">
    @foreach (\App\Models\Idea::LABEL_STATUS as $status => $label)
        <div class="col-12 col-sm-6 col-xl-4">
            <x-kartu-statistik :label="'Ide '.$label" :nilai="$idePerStatus[$status] ?? 0" ikon="bi-lightbulb" />
        </div>
    @endforeach
    <div class="col-12 col-sm-6 col-xl-4"><x-kartu-statistik label="Total suka" :nilai="$totalLike" ikon="bi-heart" /></div>
    <div class="col-12 col-sm-6 col-xl-4"><x-kartu-statistik label="Total pengguna" :nilai="$totalUser" ikon="bi-people" /></div>
</div>
@endsection
