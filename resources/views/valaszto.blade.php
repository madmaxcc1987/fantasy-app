 @extends('layout')
 @section('content')
<main>

 <h1 class="cim">Karakter választó</h1>

    <!-- Név beíró mező -->
    <div class="nev-container">
      <label for="karakter-nev">Karakter neve:</label>
      <input type="text" id="karakter-nev" name="karakter-nev">
    </div>

    <div class="karakterek">

  <!-- Lovag blokk -->
  <div class="karakter">
    <!-- rejtett rádiógomb -->
    <input type="radio" name="karakter" id="knight" value="lovag" hidden>
    <!-- a label az, ami kattintható -->
    <label for="lovag">
      <img src="/assets/img/knight1.jpg" alt="Lovag" id="knight">
      <p>Lovag</p>
    </label>
      <div>
        <button class="btn btn-secondary mt-6">Korábbi mentés betöltése</button>
      </div>

  </div>


  <!-- Varázslónő blokk -->
  <div class="karakter">
    <input type="radio" name="karakter" id="varazslono" value="varazslono" hidden>
    <label for="varazslono">
      <img src="/assets/img/Sorceress1.jpg" alt="Varázslónő" id="varazslono">
      <p>Varázslónő</p>
    </label>
    <a href="/bevezeto" class="btn btn-secondary">Belépés</a>
    {{-- <button>Új játék</button> --}}
  </div>

</div>


    <div class="corner bal-felso"></div>
    <div class="corner jobb-felso"></div>
    <div class="corner bal-also"></div>
    <div class="corner jobb-also"></div>
  </div>
</main>
@endsection
