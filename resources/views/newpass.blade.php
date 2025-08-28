 @extends('layout')
 @section('content')
<main class="flex-container">
  <!-- Bal oldal: kép -->
  <div class="image-container">
    <img src="/assets/img/main2.jpg" alt="Kép" class="mainimg2">
  </div>

  <!-- Jobb oldal: bejelentkezés és regisztráció -->
  <div class="forms-container">
    <!-- Bejelentkezés -->
    <section class="login">
      <h2>Új jelszó!</h2>
      <form action="/newpass" method="post">
         @csrf
            <label for="npassword" class="form-label">Új jelszó:</label>
            <input type="password" id="npassword" class="form-control">
            @error('npassword')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        <div class="mb-3">
            <label for="npassword_confirmation" class="form-label">Jelszó megerősítése:</label>
            <input type="password" id="npassword_confirmation" class="form-control">
            @error('npassword_confirmation')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <button class="btn btn-secondary w-100" type="submit">Jelszó megváltoztatása</button>
      </form>
    </section>
    </div>
</main>
@endsection
