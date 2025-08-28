@extends('layout')
@section('content')

<main class="flex-container">
  <div class="image-container">
    <img src="{{ asset('assets/img/main2.jpg') }}" alt="Kép" class="mainimg2">
  </div>

  <div class="forms-container">
    <section class="login">
      <h2>Bejelentkezés</h2>

      {{-- Flash message (pl. hibás belépés) --}}
      @if(session('failed'))
        <div class="alert alert-danger">
          {{ session('failed') }}
        </div>
      @endif

      <form action="{{ url('/login') }}" method="post">
        @csrf

        <div class="mb-3">
          <label for="felhasznalonev" class="form-label">Felhasználónév:</label>
          {{-- fontos: name="username" --}}
          <input type="text" id="felhasznalonev" name="username" class="form-control" value="{{ old('username') }}">
          @error('username')
            <p class="text-danger">{{ $message }}</p>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Jelszó:</label>
          <input type="password" name="password" id="password" class="form-control">
          @error('password')
            <p class="text-danger">{{ $message }}</p>
          @enderror
        </div>

        <div class="d-flex justify-content-between">
          <button class="btn btn-secondary w-60" type="submit">Bejelentkezés</button>
          <a href="{{ url('/newpass') }}" class="btn btn-secondary">Elfelejtett jelszó</a>
        </div>
      </form>
    </section>
  </div>
</main>

@endsection
