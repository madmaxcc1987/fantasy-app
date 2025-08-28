 @extends('layout')
 @section('content')

    <main class="flex-container">
  <!-- Bal oldal: kép -->
  <div class="image-container">
    <img src="/assets/img/main2.jpg" alt="Kép" class="mainimg2">
  </div>

  <!-- Jobb oldal: bejelentkezés és regisztráció -->
  <div class="forms-container">
    {{-- <!-- Bejelentkezés -->
    <section class="login">
      <h2>Bejelentkezés</h2>
      <div class="mb-3">
        <form action="/login" method="post">
            @error('failed')
                <div class="alert alert-danger">
                    <p>{{$message}}</p>
                </div>
            @enderror
         @csrf

            <label for="username" class="form-label">Felhasználónév:</label>
            <input type="text" id="username" class="form-control">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Jelszó:</label>
            <input type="password" id="password" class="form-control">
        </div>
        <div class="d-flex justify-content-between">
            <button class="btn btn-secondary w-60" type="submit">Bejelentkezés</button>
            <button class="btn btn-secondary w-60" type="submit">Elfelejtett jelszó</button>
        </div>
      </form>
    </section> --}}

    <!-- Regisztráció -->
    <section class="register mt-5">
      <h2>Regisztráció</h2>
      <form action="/reg" method="post">
        @csrf
      <div class="mb-3">
        <label for="email" class="form-label">E-mail cím:</label>
        <input type="email" name="email" id="email" class="form-control" value="{{old('email')}}">
         @error('email')
            <p class="text-danger">{{ $message }}</p>
        @enderror
      </div>
      <div class="mb-3">
        <label for="felhasznalonev" class="form-label">Felhasználónév:</label>
        <input type="text" name="felhasznalonev" id="felhasznalonev" class="form-control" value="{{old('felhasznalonev')}}">
        @error('felhasznalonev')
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
        <div class="mb-3">
        <label for="karakternev" class="form-label">Karaktered neve:</label>
        <input type="text" name="karakternev" id="karakternev" class="form-control">
         @error('karakternev')
            <p class="text-danger">{{ $message }}</p>
        @enderror
        </div>
        <button class="btn btn-secondary w-100" type="submit">Regisztráció</button>
        </form>
        <div class="bottom-right-button">
        <a href="/login" class="btn btn-secondary mt-3">Van már fiókod?</a>
      </div>
    </section>
  </div>
</main>
@endsection
