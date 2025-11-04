@extends('layouts.presensi')

@section('header')
<style>
    .webcam-capture, .webcam-capture video {
        display: inline-block;
        width: 100% !important;
        margin: 10px auto 0 auto;
        margin-top: 20px;
        height: auto !important;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    #lokasi {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        margin-top: 50px;
        margin-bottom: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .container-presensi {
        padding: 15px;
        margin-top: 10px;
    }
    .capture-info {
        text-align: center;
        margin: 10px 0;
        color: #666;
        font-size: 14px;
    }
    #map { height: 250px; }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
 <!-- Make sure you put this AFTER Leaflet's CSS -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- App Header -->
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Presensi</div>
    <div class="right"></div>
</div>
@endsection

@section('content')

<div class="container-presensi">
    <div class="row">
        <div class="col">
            <input type="hidden" id="lokasi">
            <div class="webcam-capture"></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        @if($cek > 0)
        <button id="takeabsen" class="btn btn-danger btn-block">
            <ion-icon name="camera"></ion-icon>
            Absen Pulang
        </button>
        @else
        <button id="takeabsen" class="btn btn-primary btn-block">
            <ion-icon name="camera"></ion-icon>
            Absen Masuk
        </button>
        @endif
    </div>
</div>

<div class="row mt-2">
    <div class="col">
        <div id="map"></div>
    </div>
</div>

<audio id="notifikasi_in">
    <source src="{{ asset('assets/sound/notifikasi_in.mp3') }}" type="audio/mpeg">
</audio>

<audio id="notifikasi_out">
    <source src="{{ asset('assets/sound/notifikasi_out.mp3') }}" type="audio/mpeg">
</audio>

@endsection

@push('myscript')
<script>
    Webcam.set({
        width: 480,
        height: 640,
        image_format: 'jpeg',
        jpeg_quality: 80
    });
    Webcam.attach('.webcam-capture');

    var lokasi = document.getElementById('lokasi');
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(successCallback, errorCallback);
    } else {
        lokasi.value = "Geolocation is not supported by this browser.";
    }

    function successCallback(position) {
        lokasi.value = position.coords.latitude + ", " + position.coords.longitude;
        var map = L.map('map').setView([position.coords.latitude, position.coords.longitude], 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        var marker = L.marker([position.coords.latitude, position.coords.longitude]).addTo(map);
        // var circle = L.circle([-5.358695026382551, 105.28982392698568], {
        //     color: 'red',
        //     fillColor: '#f03',
        //     fillOpacity: 0.5,
        //     radius: 20
        // }).addTo(map);
    }

    function errorCallback(error) {
        lokasi.value = "Error: " + error.code;
    }

    $("#takeabsen").click(function() {
        Webcam.snap(function(uri) {
           image = uri; 
        });
        var lokasi = $("#lokasi").val();
        $.ajax({
            type:'POST',
            url:'/presensi/store',
            data:{
                _token: '{{ csrf_token() }}',
                image:image,
                lokasi:lokasi
            },
            cache:false,
            success:function(respond){
                var status = respond.split("|")[0];
                var message = respond.split("|")[1];
                var type = respond.split("|")[2];
                if(status == "success"){
                    if(type == "in"){
                        document.getElementById("notifikasi_in").play();
                    }else{
                        document.getElementById("notifikasi_out").play();
                    }
                    Swal.fire({
                        title: 'Success!',
                        text: message,
                        icon: type,
                        confirmButtonText: 'OK'
                    })
                    setTimeout("location.href = '/dashboard'", 3000);
                }else{
                    Swal.fire({
                        title: 'Error!',
                        text: message,
                        icon: type,
                        confirmButtonText: 'OK'
                    })
                }
            },
            error:function(data){
                console.log(data);
            }
        })
    });
</script>
@endpush