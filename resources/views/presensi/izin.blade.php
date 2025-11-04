@extends('layouts.presensi')

@section('header') 
    <div class="appHeader bg-primary text-light">
        <div class="left">
            <a href="javascript:;" class="headerButton goBack">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle">Izin / Sakit</div>
        <div class="right"></div>
    </div>
@endsection

@section('content')
<div class="row" style="margin-top: 70px">
    <div class="col">
    @foreach ($dataizin as $d)
<ul class="listview image-listview">
    <li>
        <div class="item">
            <div class="in">
                <div>
                    <b>{{ date('d-m-Y', strtotime($d->tgl_izin)) }} ({{ $d->status == 'i' ? 'Izin' : 'Sakit' }})</b>
                    <br>
                    <small class="text-muted">{{ $d->keterangan }}</small>
                </div>
                @if ($d->status_approved == '0')
                <span class="badge bg-warning">Pending</span>
                @elseif ($d->status_approved == '1')
                <span class="badge bg-success">Disetujui</span>
                @elseif ($d->status_approved == '2')
                <span class="badge bg-danger">Ditolak</span>
                @endif
            </div>
        </div>
    </li>
</ul>
@endforeach
</div>
</div>
<div class="fab-button bottom-right" style="margin-bottom: 70px">
     <a href="{{ route('buatizin') }}" class="fab">
        <ion-icon name="add-outline"></ion-icon>
     </a>
</div>
@endsection
