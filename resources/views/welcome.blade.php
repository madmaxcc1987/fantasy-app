@extends('layout')
@section('content')
    <main>
        <div class="maindiv">
        <img class="mainimg" src="{{asset ('assets/img/main1.jpg')}}" alt="">
      </div>

      <div class="bottom-center-button">
        <a href="/reg" class="btn btn-secondary">Belépés</a>
      </div>

      <div class="bottom-center-wrapper">
        <h1 class="bottom-title">Kalandjáték Könyv</h1>
      </div>
    </main>
@endsection
