 @extends('layout')
 @section('content')
  <main>
      <div class="grid-container">
        <!-- BAL PANEL -->
        <div class="left-panel">
          <!-- 1) Statok 2×2 -->
          <div class="stats-grid">
            <div class="stat1"><img src="assets/img/elet2.png" alt="Élet">Élet: <span style="color: rgb(12, 189, 12);">10</span></div>
            <div class="stat2"><img src="assets/img/tam.png" alt="Támadás">Támadás:<span style="color:red;">1</span></div>
            <div class="stat3"><img src="assets/img/ved.png" alt="Védelem">Védelem:<span style="color:rgb(66, 211, 255);">3</span></div>
            <div class="stat4"><img src="assets/img/bat.png" alt="Bátorság">Bátorság:<span style="color:rgb(255, 66, 246);">2</span></div>
          </div>

          <!-- 2) Tárhely 4 mező -->
          <div class="tarhely-grid">
            <div class="slot1"></div>
            <div class="slot2"></div>
            <div class="slot3"></div>
            <div class="slot4"></div>
          </div>

          <!-- 3) Karakter +  dobókocka -->
          <div class="bottom-grid">
            <img class="char-img" src="assets/img/knight2.jpg" alt="Karakter">
            <div class="dice-wrap">
              <img id="dice" src="assets/img/Dice-1.svg" alt="dobókocka">
            </div>
            <p id="total"></p>
            <button onclick="RollDice()" class="btn btn-secondary">Kockadobás</button>
          </div>
        </div>

        <!-- JOBB PANEL -->
         <!-- leiras -->
        <div class="right-panel">
          <div class="text-header">
            <p class="leiras">TEXT</p>
          </div>
          <!-- Játéktér -->
          <div class="jatekter">

            <img src="assets/img/hatter5.jpg" alt="">
          </div>
        </div>
      </div>
      <script>
    const images = [
      "assets/img/Dice-1.svg",
      "assets/img/Dice-2.svg",
      "assets/img/Dice-3.svg",
      "assets/img/Dice-4.svg",
      "assets/img/Dice-5.svg",
      "assets/img/Dice-6.svg"
    ];
    const diceImg = document.getElementById("dice");
    const totalP  = document.getElementById("total");

    function RollDice() {
      // pörgető animáció
      diceImg.classList.add("roll");

      setTimeout(() => {
        const val = Math.floor(Math.random() * 6); // 0–5
        diceImg.src = images[val];
        diceImg.classList.remove("roll");
        totalP.textContent = ` ${val + 1}`;
      }, 1000);
    }

    // első rendernél is dobjunk egyet
    RollDice();
  </script>
    </main>
@endsection
